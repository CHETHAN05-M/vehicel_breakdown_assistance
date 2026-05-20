# Copilot Instructions for Vehicle Breakdown Assistance Management System

## Project Overview
VBAMS is a **three-tier PHP web application** managing vehicle breakdown assistance requests through Admin, Driver, and User portals. The system handles request workflow (new → approved → assigned → completed) with role-based access control. Built on XAMPP (MariaDB + PHP 7.2).

## Architecture & Key Patterns

### Database Layer
- **PDO with Prepared Statements**: All queries use `$dbh->prepare()` with `:param` binding
- **Connection File**: [includes/dbconnection.php](includes/dbconnection.php) provides single `$dbh` object (MariaDB on `localhost`, no password)
- **Core Tables**: `tbladmin` (1 admin user), `tbluser` (end users), `tbldriver`, `tblbook` (requests with workflow)
- **Request Status Flow**: `NULL` (new) → `'Approved'` → `'On The Way'` → `'Completed'`/`'Rejected'` (stored in `tblbook.Status`)
- **Assignment**: `tblbook.AssignTo` field stores driver username string; `NULL` means unassigned

### Authentication & Sessions
- **Session Keys Vary by Role**:
  - Admin: `$_SESSION['vamsaid']` (user ID), `$_SESSION['login']` (username)
  - Driver: `$_SESSION['vamsid']` (user ID), `$_SESSION['vamsdid']` (driver ID), `$_SESSION['login']` (username)
  - User: `$_SESSION['userid']` (user ID)
- **Protected Page Pattern**: `session_start()` + check `strlen($_SESSION['key'])==0` or `empty($_SESSION['key'])` → redirect to `logout.php`
- **Password Storage**: MD5 hashing (deprecated; uses `md5($password)`)
- **Remember Me**: Sets 10-year cookies with `setcookie(..., time() + (10 * 365 * 24 * 60 * 60))`

### Three Portals
| Portal | Entry | Session Key | View | Modify |
|--------|-------|-------------|------|--------|
| **Admin** | `admin/login.php` | `vamsaid` | All requests, drivers, reports | Approve, assign, reject requests |
| **Driver** | `driver/login.php` | `vamsid`/`vamsdid` | Assigned requests only | Update status, add remarks |
| **User** | `user-login.php` | `userid` | Own bookings | Create new requests |

### Core Workflows
1. **Booking**: User POST form → `INSERT tblbook` (Status=NULL) → Admin sees in "New Requests" card
2. **Approval**: Admin approves → UPDATE `Status='Approved'` → Admin assigns to driver via `AssignTo=driverusername`
3. **Execution**: Driver sees request, marks `'On The Way'`, then `'Completed'` with optional `Remark`
4. **Dashboard Cards**: Filter by Status using WHERE clauses; use `rowCount()` for counts

## Code Patterns

### Form Processing
```php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $field = isset($_POST['field']) ? trim($_POST['field']) : '';
    
    $sql = "INSERT INTO tblbook(...) VALUES(:field,...)";
    $query = $dbh->prepare($sql);
    $query->bindParam(':field', $field, PDO::PARAM_STR);
    $query->execute();
    $id = $dbh->lastInsertId();
}
```

### Query Patterns
- **Count records**: `SELECT * FROM table WHERE condition` + `$query->rowCount()`
- **Fetch objects**: `$query->fetchAll(PDO::FETCH_OBJ)` for loops, `fetch(PDO::FETCH_OBJ)` for single row
- **Date filters**: `WHERE DATE >= :start AND DATE <= :end` with `bindParam(..., PDO::PARAM_STR)`

### Output Security
- **Always escape**: `echo htmlentities($user_var);` when outputting to HTML
- **Examples**: Dashboard counts, user details, booking remarks

### Include Pattern
Admin pages consistently use:
```php
<?php include_once('includes/header.php'); ?>  <!-- Top navigation -->
<div class="main_content">
    <?php include_once('includes/sidebar.php'); ?> <!-- Left menu -->
    <!-- Page content here -->
</div>
```

## File Organization
- **Public pages** (root): `index.php`, `about-us.php`, `user-login.php`, `user-register.php`, `booking-request.php`
- **Admin**: `admin/*.php` + `admin/includes/{header,sidebar,dbconnection}.php`
- **Driver**: `driver/*.php` + `driver/includes/{header,sidebar,dbconnection}.php`
- **User**: `user/*.php`
- **Assets**: `css1/` (primary), `assets/vendor/` (Bootstrap, FA, charts), `img1/` (categorized images)
- **Setup**: `vehassitancemsdb.sql` (full schema), `add_user_table.sql`, `setup-user-table.php`

## Workflow Examples

### Add New Request Status
1. Code Status constant checks (`'Completed'`, `'Rejected'`, etc.) scattered throughout
2. Add new status to WHERE clauses in dashboard cards
3. Ensure driver views show filtered requests: `WHERE Status=:status AND AssignTo=:driver`
4. Update driver status-change SQL: `UPDATE tblbook SET Status=:newstatus WHERE ID=:id`

### Create Admin Report
Reference [admin/between-dates-reports.php](admin/between-dates-reports.php):
```php
WHERE UpdationDate BETWEEN :startdate AND :enddate
bindParam(':startdate', $sdate.' 00:00:00', PDO::PARAM_STR);
bindParam(':enddate', $edate.' 23:59:59', PDO::PARAM_STR);
```

### Modify Dashboard Queries
Edit [admin/dashboard.php](admin/dashboard.php) query cards (`SELECT * FROM tblbook WHERE Status=...`), or [driver/dashboard.php](driver/dashboard.php) with additional filter `AssignTo=:did`.

## Security & Quality Notes
- **MD5 deprecated**: Migrate to `password_hash(PASSWORD_BCRYPT)` on next auth overhaul
- **No CSRF tokens**: Consider adding to forms if expanding admin functions
- **HTML escaping inconsistent**: Apply `htmlentities()` to all user outputs (done in dashboards, missing in some detail pages)
- **Prepared statements universal**: SQL injection safe throughout

## Development Setup
- **Database**: XAMPP MariaDB, database `vehassitancemsdb`, user `root` (no password)
- **Error handling**: Development uses `error_reporting(E_ALL); ini_set('display_errors',1)` (see [user-register.php](user-register.php))
- **Testing**: Browser test at `http://localhost/vehicleassitancems/`; check session keys with `var_dump($_SESSION);`
- **Debugging**: Database errors visible in catch blocks; session state in dashboards via `var_dump($_SESSION)`
