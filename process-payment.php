<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if(isset($_POST['pay'])) {
    $bookingnumber = $_POST['bookingnumber'];
    $paymentmethod = $_POST['payment_method'];
    
    $sql = "UPDATE tblbook SET PaymentMethod=:pm, PaymentStatus='Paid' WHERE BookingNumber=:bn";
    $query = $dbh->prepare($sql);
    $query->bindParam(':pm', $paymentmethod, PDO::PARAM_STR);
    $query->bindParam(':bn', $bookingnumber, PDO::PARAM_STR);
    
    if($query->execute()) {
        echo "<script>alert('Payment Successful!'); window.location='track-request.php';</script>";
        // We could also add a tracking record here
        $remark = "Payment completed via $paymentmethod.";
        $status = "Paid";
        $sqlTrack = "INSERT INTO tbltracking(BookingNumber, Remark, Status) VALUES(:bn, :rem, :stat)";
        $queryTrack = $dbh->prepare($sqlTrack);
        $queryTrack->bindParam(':bn', $bookingnumber, PDO::PARAM_STR);
        $queryTrack->bindParam(':rem', $remark, PDO::PARAM_STR);
        $queryTrack->bindParam(':stat', $status, PDO::PARAM_STR);
        $queryTrack->execute();
    } else {
        echo "<script>alert('Payment failed. Try again.');</script>";
    }
}

$bn = $_GET['bookingnumber'];
$sql = "SELECT * FROM tblbook WHERE BookingNumber=:bn";
$query = $dbh->prepare($sql);
$query->bindParam(':bn', $bn, PDO::PARAM_STR);
$query->execute();
$row = $query->fetch(PDO::FETCH_OBJ);

if(!$row) {
    header('location:track-request.php');
}
?>
<!DOCTYPE html>
<html lang="zxx">
<head>
    <title>NexGen Auto || Payment</title>
    <link rel="stylesheet" href="css1/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .payment-box {
            max-width: 500px;
            margin: 50px auto;
            padding: 30px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        .method-card {
            border: 2px solid #eee;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .method-card:hover { border-color: #6366f1; background: #f8faff; }
        .method-card input { display: none; }
        .method-card.active { border-color: #6366f1; background: #eef2ff; }
    </style>
</head>
<body>
    <?php include('includes/header.php');?>

    <div class="container">
        <div class="payment-box">
            <h3 class="text-center">Final Payment</h3>
            <hr>
            <div class="d-flex justify-content-between mb-3">
                <span>Booking Number:</span>
                <strong>#<?php echo $row->BookingNumber; ?></strong>
            </div>
            <div class="d-flex justify-content-between mb-4">
                <span style="font-size: 18px;">Total Amount:</span>
                <strong style="font-size: 24px; color: #6366f1;">₹<?php echo number_format($row->ServiceAmount, 2); ?></strong>
            </div>

            <form method="post">
                <input type="hidden" name="bookingnumber" value="<?php echo $row->BookingNumber; ?>">
                
                <label>Select Payment Method:</label>
                <div class="method-card active" onclick="selectMethod(this, 'Online')">
                    <input type="radio" name="payment_method" value="Online" checked>
                    <strong><i class="fa fa-credit-card"></i> Online Payment</strong>
                    <p class="mb-0 text-muted" style="font-size: 12px;">Credit/Debit Card, UPI, Net Banking</p>
                </div>
                <div class="method-card" onclick="selectMethod(this, 'Cash')">
                    <input type="radio" name="payment_method" value="Cash">
                    <strong><i class="fa fa-money"></i> Cash</strong>
                    <p class="mb-0 text-muted" style="font-size: 12px;">Pay directly to the mechanic</p>
                </div>

                <button type="submit" name="pay" class="btn btn-primary btn-block btn-lg mt-4" style="background: #6366f1; border: none;">Confirm Payment</button>
            </form>
        </div>
    </div>

    <script>
        function selectMethod(el, method) {
            document.querySelectorAll('.method-card').forEach(c => c.classList.remove('active'));
            el.classList.add('active');
            el.querySelector('input').checked = true;
        }
    </script>
</body>
</html>
