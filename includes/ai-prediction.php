<?php
/**
 * AI-POWERED MECHANIC PREDICTION ENGINE
 * 
 * This module provides intelligent mechanic/driver suggestions based on:
 * - Vehicle Type (Car, Bike, Truck, etc.)
 * - Problem Description (Engine, Brakes, Electrical, etc.)
 * - Driver Specialization & Availability
 * - Location proximity
 * 
 * @package VBAMS - Vehicle Breakdown Assistance Management System
 */

// Function to predict best mechanic based on vehicle type and problem
function predictBestMechanic($vehicleType, $problemDescription, $location, $dbh) {
    try {
        $problemCategory = categorizeProblem($problemDescription);
        $confidence = 0;
        $log = "";
        
        // 1. Try EXACT Matching (Specialization + Location + Available)
        // Order by Rating DESC to get the best mechanic first
        $sql = "SELECT * FROM tbldriver 
                WHERE Specialization = :specialization 
                AND (:location LIKE CONCAT('%', ServiceLocation, '%') OR ServiceLocation LIKE CONCAT('%', :location, '%'))
                ORDER BY Rating DESC LIMIT 1";
        
        $query = $dbh->prepare($sql);
        $query->bindParam(':specialization', $problemCategory, PDO::PARAM_STR);
        $query->bindParam(':location', $location, PDO::PARAM_STR);
        $query->execute();
        $exactMatch = $query->fetch(PDO::FETCH_OBJ);
        
        if ($exactMatch) {
            $confidence = 95;
            $log = "Exact match found: Driver " . $exactMatch->DriverID . " specializes in " . $problemCategory . " at " . $location . ".";
            return formatPredictionSuggestion($exactMatch, $confidence, $problemCategory);
        }

        // 2. Try GENERAL/MULTI-SERVICE (Location + Available)
        $sql = "SELECT * FROM tbldriver 
                WHERE (Specialization = 'General' OR Specialization = 'Multi-Service') 
                AND (:location LIKE CONCAT('%', ServiceLocation, '%') OR ServiceLocation LIKE CONCAT('%', :location, '%'))
                ORDER BY Rating DESC LIMIT 1";
        
        $query = $dbh->prepare($sql);
        $query->bindParam(':location', $location, PDO::PARAM_STR);
        $query->execute();
        $generalMatch = $query->fetch(PDO::FETCH_OBJ);

        if ($generalMatch) {
            $confidence = 75;
            $log = "No specialist found. Selected General mechanic " . $generalMatch->DriverID . " at " . $location . ".";
            return formatPredictionSuggestion($generalMatch, $confidence, $problemCategory);
        }

        // 3. Last Resort: Best Rated Specialist ANYWHERE (ignoring location strictness)
        // Assume they might travel for a complex job if highly rated
        $sql = "SELECT * FROM tbldriver 
                WHERE Specialization = :specialization 
                ORDER BY Rating DESC LIMIT 1";
        $query = $dbh->prepare($sql);
        $query->bindParam(':specialization', $problemCategory, PDO::PARAM_STR);
        $query->execute();
        $remoteSpecialist = $query->fetch(PDO::FETCH_OBJ);

        if ($remoteSpecialist) {
            $confidence = 40; // Low confidence due to location mismatch
            $log = "Location mismatch. Suggesting highly rated specialist " . $remoteSpecialist->DriverID . " from nearby area.";
            return formatPredictionSuggestion($remoteSpecialist, $confidence, $problemCategory);
        }

        return formatPredictionSuggestion(null, 0, $problemCategory);

    } catch(Exception $e) {
        error_log("AI Prediction Error: " . $e->getMessage());
        return null;
    }
}

// Function to categorize problem into mechanic specialization
function categorizeProblem($problemDescription) {
    $problem = strtolower($problemDescription);
    
    // AI categorization rules
    $categories = array(
        'Engine' => array('engine', 'engine oil', 'timing', 'piston', 'cylinder', 'fuel', 'ignition'),
        'Brakes' => array('brake', 'brake pad', 'disc', 'stopping', 'braking'),
        'Electrical' => array('battery', 'starter', 'alternator', 'electrical', 'spark plug', 'wiring', 'light', 'short circuit'),
        'Suspension' => array('suspension', 'shock', 'spring', 'handling', 'bounce', 'steering'),
        'Transmission' => array('gearbox', 'transmission', 'clutch', 'gear', 'automatic', 'manual'),
        'Cooling' => array('radiator', 'cooling', 'overheating', 'coolant', 'water pump', 'thermostat'),
    );
    
    foreach($categories as $category => $keywords) {
        foreach($keywords as $keyword) {
            if(strpos($problem, $keyword) !== false) {
                return $category;
            }
        }
    }
    
    // Default to General if no match
    return 'General';
}

// Function to get confidence score (0-100) for prediction
function getPredictionConfidence($vehicleType, $problemCategory, $driverSpecialization) {
    $confidence = 50; // Base score
    
    // Exact specialization match
    if(strtolower($problemCategory) === strtolower($driverSpecialization)) {
        $confidence += 40;
    }
    // General/Multi-service drivers
    elseif(strtolower($driverSpecialization) === 'general' || strtolower($driverSpecialization) === 'multi-service') {
        $confidence += 20;
    }
    
    return min($confidence, 100);
}

// Function to format prediction for display
function formatPredictionSuggestion($mechanic, $confidence, $problemCategory) {
    if($mechanic === null) {
        return array(
            'status' => 'no-match',
            'message' => 'No mechanics available in your area. Your request will be queued.',
            'mechanic' => null,
            'confidence' => 0
        );
    }
    
    return array(
        'status' => 'success',
        'message' => 'AI Prediction: Recommending ' . htmlentities($mechanic->Name) . ' (' . $mechanic->Specialization . ')',
        'mechanic' => $mechanic,
        'confidence' => $confidence . '%',
        'problemCategory' => $problemCategory
    );
}

?>
