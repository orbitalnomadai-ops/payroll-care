<!-- Topbar -->
<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>


                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav  ml-auto">

                         <!-- Nav Item - User Information -->
                        <li class="nav-item">
                            
                            <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                                <img class="img-profile rounded-circle"
                                    src="img/undraw_profile.svg" height="30px" width="30px">
                                <!-- Dropdown - User Information -->
                                    <?php require_once __DIR__ . '/../db_connect.php';

?>
                                    <?php // Prepare a statement to fetch the full name from employeesinfo table
                                        $stmt = $conn->prepare("SELECT full_name FROM employeesinfo WHERE email = ?");
                                        $stmt->bind_param("s", $email);
                                        $stmt->execute();
                                        $result1 = $stmt->get_result();
                                        $user1 = $result1->fetch_assoc();

                                        $stmt = $conn->prepare("SELECT username FROM hrminfo WHERE email = ?");
                                        $stmt->bind_param("s", $email);
                                        $stmt->execute();
                                        $result2 = $stmt->get_result();
                                        $user2 = $result2->fetch_assoc();

                                        if ($result1->num_rows > 0) {
                                            $name1 = $user1['full_name'];
                                            echo $name1;
                                        }

                                        if ($result2->num_rows > 0) {
                                            $name2 = $user2['username'];
                                            echo $name2;
                                        } ?>
                                </span>
                            </li>
                            
                            <li class="nav-item">
                                <a  onclick="return confirm('Are you sure you want to logout');" class="btn btn-danger" href="logout.php"><i class="fas fa-sign-out-alt fa-fw" style="color: #ffffff;"></i>Logout</a>
                            </li>
                    </ul>
                    

</nav>
                <!-- End of Topbar -->
