 <!-- header area start -->
        <header id="sticker">
            <div class="header-top">
                <div class="container">
                    <?php 
                    // Display login message if exists
                    if(isset($_SESSION['login_message'])) {
                        echo '<div style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 10px; text-align: center;">';
                        echo $_SESSION['login_message'];
                        unset($_SESSION['login_message']);
                        echo '</div>';
                    }
                    ?>
                    <div class="row">
                        <div class="col-md-7">
                            <!-- welcome message start -->
                            <div class="welcome-msg">
                                <ul>
                                    <?php
$sql="SELECT * from tblpage where PageType='contactus'";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);

$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $row)
{               ?>
                                    <li> <p> <span> Contact: </span><?php  echo htmlentities($row->MobileNumber);?></p></li>
                                    <li> <p> <span> Email: </span><?php  echo htmlentities($row->Email);?></p></li><?php $cnt=$cnt+1;}} ?>
                                </ul>
                            </div>
                            <!-- welcome message end -->
                        </div>
                        <div class="col-md-5">
                            <div class="header-top-menu">
                                <!-- top social start -->
                                <div class="top-social">
                                    <ul>
                                        <li><a href="#"> <i class="fa fa-facebook"></i> </a></li>
                                        <li><a href="#"> <i class="fa fa-google-plus"></i> </a></li>
                                        <li><a href="#"> <i class="fa fa-twitter"></i> </a></li>
                                        <li><a href="#"> <i class="fa fa-instagram"></i> </a></li>
                                        <li><a href="#"> <i class="fa fa-pinterest-p"></i> </a></li>
                                        <?php if(isset($_SESSION['userid'])): ?>
                                            <li><a href="/vehicleassitancems/user/dashboard.php" style="color: #4ecdc4; font-weight: bold;">My Dashboard</a></li>
                                            <li><a href="/vehicleassitancems/user/logout.php" style="color: #ff6b6b; font-weight: bold;">Logout (<?php echo isset($_SESSION['username']) ? htmlentities(explode(' ', $_SESSION['username'])[0]) : 'User'; ?>)</a></li>
                                        <?php else: ?>
                                            <li><a href="/vehicleassitancems/user-register.php" style="color: #ff6b6b; font-weight: bold;">Register</a></li>
                                            <li><a href="/vehicleassitancems/user-login.php" style="color: #4ecdc4; font-weight: bold;">User Login</a></li>
                                        <?php endif; ?>
                                        <li><a href="/vehicleassitancems/admin/login.php">Admin</a></li>
                                        <li><a href="/vehicleassitancems/driver/login.php">Driver</a></li>
                                    </ul>
                                </div>
                                <!-- top social end -->
                              
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- mainmenu area start -->
            <div class="main-menu-area hidden-xs">
                <div class="container">
                    <div class="menu-position">
                        <div class="row">
                            <div class="col-md-3 col-sm-2">
                                <!-- logo start -->
                                <div class="logo">
                                       <h1>NexGen Auto</h1>
                                    </a>
                                </div>
                                <!-- logo end -->
                            </div>
                            <div class="col-md-9 col-sm-10 static">
                                <!-- main-menu start -->
                                <div class="main-menu">
                                    <nav>
                                        <ul>
                                            <!-- single menu -->
                                            <li class="has-sub"><a href="/vehicleassitancems/index.php">Home</a></li>
                                            <!-- single menu -->

                                            
                                            <!-- single menu -->
                                            <li><a href="/vehicleassitancems/contact.php">Contact Us</a></li>
                                            <li><a href="/vehicleassitancems/track-request.php">Track Request</a></li>

                                            
                                            <!-- Dynamic Main Menu Items -->
                                            <?php if(isset($_SESSION['userid'])): ?>
                                                <li><a href="/vehicleassitancems/user/dashboard.php">Dashboard</a></li>
                                                <li><a href="/vehicleassitancems/user/logout.php" style="color:red;">Logout</a></li>
                                            <?php else: ?>
                                                <li><a href="/vehicleassitancems/user-login.php">Login</a></li>
                                                <li><a href="/vehicleassitancems/user-register.php">Register</a></li>
                                            <?php endif; ?>
                                            
                                            
                                            <!-- single menu -->
                                           
                                        </ul>
                                    </nav>
                                </div>
                                <!-- main-menu start -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- mainmenu area end -->
            <!-- mobile menu area start -->
            <div class="mobile-menu-area hidden-lg hidden-md hidden-sm">
                <div class="container">
                    <div class="row">
                        <div class="col-xs-12">
                            <div class="logo">
                                <a href="/vehicleassitancems/index.php">
                                    <img src="/vehicleassitancems/img1/logo-light.png" alt="">
                                </a>
                            </div>
                            <div class="mobile-menu">
                                <nav>
                                    <ul>
                                        <li class="has-sub"><a href="/vehicleassitancems/index.php">Home</a></li>
                                            <!-- single menu -->

                                            
                                            <!-- single menu -->
                                            <li><a href="/vehicleassitancems/contact.php">Contact Us</a></li>
                                            <li><a href="/vehicleassitancems/track-request.php">Track Request</a></li>

                                            </ul>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- mobile menu area end -->
        </header>
        <!-- header area end -->