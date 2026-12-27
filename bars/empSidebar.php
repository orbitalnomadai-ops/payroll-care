<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-wrench"></i>
        </div>
        <div class="sidebar-brand-text mx-3">P<small style="text-transform: lowercase;">ayroll </small>C<small style="text-transform: lowercase;">are</small>  </div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item active">
        <a class="nav-link" href="indexEmployee.php">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span></a>
    </li>

    <!-- Heading -->
    <div class="sidebar-heading">
        Interface
    </div>
    
    <!-- Nav Item -Pay Slip -->
    <li class="nav-item active">
        <a class="nav-link" href="individualPayslip.php">
            <i class="fas fa-fw fa-receipt"></i>
            <span>Pay Slip</span></a>
    </li>

    <!-- Nav Item - Sanctions -->
    <li class="nav-item active">
        <a class="nav-link" href="individualSanctions.php">
        <i class="fas fa-ban fa-md"></i>
            <span>Sanctions</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

     <!-- Heading -->
     <div class="sidebar-heading">
            Addons
     </div>
     
     <!-- Nav Item - Deductions
    <li class="nav-item active">
        <a class="nav-link" href="individualSettings.php">
        <i class="fas fa-cog fa-fw"></i>
            <span>Settings</span></a>
    </li> -->
    <!-- Nav Item - Utilities Collapse Menu -->
    <li class="nav-item active">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUtilities"
                    aria-expanded="true" aria-controls="collapseUtilities">
                    <i class="fas fa-cog fa-fw"></i>
                    <span>Settings</span>
                </a>
                <div id="collapseUtilities" class="collapse" aria-labelledby="headingUtilities"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">Settings Components:</h6>
                        <a class="collapse-item" href="individualProfile.php">Edit Profile</a>
                        <a class="collapse-item" href="individualChangePassword.php">Change Password</a>
                    </div>
                </div>
    </li>
    

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>


</ul>
<!-- End of Sidebar -->