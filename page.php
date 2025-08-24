<?PHP
session_start();

include("database.php");
if( !verifyStaff($con) ) 
{
	header( "Location: index.php" );
	return false;
}

$status_msg 	=	""; // Updated Successfully
$status_theme 	=	""; //danger, succcess
$status_alert 	= 	"Error!"; // Success! , Error!
?>
<?PHP 
	$sta 	= (isset($_GET['sta'])) ? trim($_GET['sta']) :  '';
	$p 		= (isset($_GET['p'])) ? trim($_GET['p']) :  'dashboard';
	$tot_pending = numRows($con,"SELECT * FROM `staff` ");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <link href="img/logo/logo.png" rel="icon">
  <title><?PHP echo $TITLE ?? 'Quotation Management System'; ?></title>
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- FontAwesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
  <!-- DataTables -->
  <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
  <style>
    body, html {
      height: 100%;
      margin: 0;
      padding: 0;
    }
    .ems-flex-root {
      display: flex;
      min-height: 100vh;
      width: 100vw;
      background: #f5f6fa;
    }
    .sidebar {
      width: 240px;
      min-width: 240px;
      max-width: 240px;
      height: 100vh;
      background: #fff;
      box-shadow: 2px 0 8px rgba(0,0,0,0.03);
      z-index: 1050;
      transition: transform 0.3s ease;
    }
    .sidebar.sidebar-open {
      transform: translateX(0);
    }
    @media (max-width: 991.98px) {
      .ems-flex-root {
        flex-direction: column;
      }
      .sidebar {
        position: fixed;
        left: 0;
        top: 0;
        height: 100vh;
        width: 240px;
        min-width: 0;
        max-width: none;
        transform: translateX(-100%);
      }
      .sidebar.sidebar-open {
        transform: translateX(0);
      }
      .sidebar-backdrop {
        display: none;
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0,0,0,0.2);
        z-index: 1049;
      }
      .sidebar-backdrop.show {
        display: block;
      }
    }
    .ems-main-content {
      flex: 1 1 0%;
      min-width: 0;
      display: flex;
      flex-direction: column;
      background: #f5f6fa;
    }
    body {
      background: #f5f6fa;
      color: #222;
    }
    .sidebar {
      background: #fff;
      min-height: 100vh;
    }
    .sidebar-header {
      padding: 0.1rem 1rem;
      border-bottom: 1px solid #e9ecef;
      text-align: center;
    }
    .sidebar-brand {
      color: #1e40af;
      font-weight: 700;
      font-size: 1.5rem;
      text-decoration: none;
      display: block;
      line-height: 1;
    }
    
    .sidebar-brand img {
      display: block;
      margin: 0;
      padding: 0;
      line-height: 1;
    }
    .sidebar-brand:hover {
      color: #1e40af;
      text-decoration: none;
    }
    .sidebar-nav {
      padding: 1rem 0;
    }
    .nav-item {
      margin: 0.25rem 0;
    }
    .nav-link {
      color: #6c757d;
      padding: 0.75rem 1.5rem;
      display: flex;
      align-items: center;
      text-decoration: none;
      transition: all 0.2s;
    }
    .nav-link:hover {
      color: #1e40af;
      background: #f8f9fa;
      text-decoration: none;
    }
    .nav-link.active {
      color: #1e40af;
      background: #e0e7ff;
      border-right: 3px solid #1e40af;
    }
    .nav-link i {
      margin-right: 0.75rem;
      width: 20px;
      text-align: center;
    }
    .topbar {
      background: #fff;
      border-bottom: 1px solid #e9ecef;
      padding: 1rem 1.5rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .topbar-left {
      display: flex;
      align-items: center;
    }
    .sidebar-toggle {
      background: none;
      border: none;
      color: #6c757d;
      font-size: 1.25rem;
      padding: 0.5rem;
      margin-right: 1rem;
      cursor: pointer;
    }
    .sidebar-toggle:hover {
      color: #1e40af;
    }
    .topbar-right {
      display: flex;
      align-items: center;
      gap: 1rem;
    }
    .user-dropdown {
      position: relative;
    }
    .user-dropdown-toggle {
      background: none;
      border: none;
      color: #6c757d;
      padding: 0.5rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      cursor: pointer;
    }
    .user-dropdown-toggle:hover {
      color: #1e40af;
    }
    .user-dropdown-menu {
      position: absolute;
      top: 100%;
      right: 0;
      background: #fff;
      border: 1px solid #e9ecef;
      border-radius: 0.375rem;
      box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15);
      min-width: 200px;
      z-index: 1000;
      display: none;
    }
    .user-dropdown-menu.show {
      display: block;
    }
    .user-dropdown-item {
      display: block;
      width: 100%;
      padding: 0.5rem 1rem;
      color: #6c757d;
      text-decoration: none;
      border: none;
      background: none;
      text-align: left;
    }
    .user-dropdown-item:hover {
      background: #f8f9fa;
      color: #1e40af;
    }
    .main-content {
      flex: 1;
      padding: 2rem;
      overflow-y: auto;
    }
    .card {
      border: none;
      box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.075);
      border-radius: 0.5rem;
    }
    .card-header {
      background: #fff;
      border-bottom: 1px solid #e9ecef;
      padding: 1rem 1.5rem;
    }
    .btn-primary {
      background: #1e40af;
      border: none;
    }
    .btn-primary:hover {
      background: #1e3a8a;
    }
    .btn-warning {
      background: #f59e0b;
      border: none;
      color: #fff;
    }
    .btn-warning:hover {
      background: #d97706;
      color: #fff;
    }
    .btn-danger {
      background: #dc2626;
      border: none;
    }
    .btn-danger:hover {
      background: #b91c1c;
    }
    .table th {
      border-top: none;
      font-weight: 600;
      color: #374151;
    }
    .breadcrumb {
      background: #fff;
      border-radius: 0.375rem;
      padding: 0.75rem 1rem;
      margin-bottom: 1.5rem;
    }
    .breadcrumb-item a {
      color: #1e40af;
      text-decoration: none;
    }
    .breadcrumb-item.active {
      color: #6c757d;
    }
  </style>
</head>
<body>
  <div class="ems-flex-root">
    <!-- Sidebar -->
    <nav class="sidebar" id="sidebar">
      <div class="sidebar-header">
        <a href="?p=dashboard" class="sidebar-brand">
          <img src="img/logo/logo.png" alt="Logo" style="height: 150px; width: auto; display: block; margin: 0; padding: 0;">
        </a>
      </div>
      <div class="sidebar-nav">
        <ul class="nav flex-column">
          <li class="nav-item">
            <a class="nav-link <?PHP echo ($p == 'dashboard') ? 'active' : ''; ?>" href="?p=dashboard">
              <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?PHP echo ($p == 'quotation') ? 'active' : ''; ?>" href="?p=quotation">
              <i class="fas fa-file-invoice"></i> Quotations
            </a>
          </li>
          <?PHP if($_SESSION["access"] == "admin" || $_SESSION["access"] == "super_admin") { ?>
          <li class="nav-item">
            <a class="nav-link <?PHP echo ($p == 'staff') ? 'active' : ''; ?>" href="?p=staff">
              <i class="fas fa-users"></i> User Management
            </a>
          </li>
          <?PHP } ?>
          <li class="nav-item">
            <a class="nav-link <?PHP echo ($p == 'profile') ? 'active' : ''; ?>" href="?p=profile">
              <i class="fas fa-user"></i> Profile
            </a>
          </li>
        </ul>
      </div>
    </nav>

    <!-- Main Content -->
    <div class="ems-main-content">
      <!-- Topbar -->
      <div class="topbar">
        <div class="topbar-left">
          <button class="sidebar-toggle" id="sidebarToggle">
            <i class="fas fa-bars"></i>
          </button>
          <h4 class="mb-0"><?PHP echo ucfirst($p); ?></h4>
        </div>
        <div class="topbar-right">
          <div class="user-dropdown">
            <button class="user-dropdown-toggle" id="userDropdownToggle">
              <i class="fas fa-user-circle"></i>
              <span><?PHP echo $_SESSION['name']; ?></span>
              <i class="fas fa-chevron-down"></i>
            </button>
            <div class="user-dropdown-menu" id="userDropdownMenu">
              <a href="?p=profile" class="user-dropdown-item">
                <i class="fas fa-user"></i> Profile
              </a>
              <a href="logout.php" class="user-dropdown-item">
                <i class="fas fa-sign-out-alt"></i> Logout
              </a>
            </div>
          </div>
        </div>
      </div>

      <!-- Main Content Area -->
      <div class="main-content">
        <!-- Alert Messages -->
        <div id="pageMessages"></div>
        
        <!-- Content -->
        <?PHP
        switch($p) {
            case 'dashboard':
                include 'dashboard.php';
                break;
            case 'quotation':
                include 'quotation.php';
                break;
            case 'quotation-add':
                include 'quotation-add.php';
                break;
            case 'quotation-edit':
                include 'quotation-edit.php';
                break;
            case 'staff':
                include 'staff.php';
                break;
            case 'staff-add':
                include 'staff-add.php';
                break;
            case 'staff-edit':
                include 'staff-edit.php';
                break;
            case 'profile':
                include 'profile.php';
                break;
            default:
                include 'dashboard.php';
                break;
        }
        ?>
      </div>
    </div>
  </div>

  <!-- Sidebar Backdrop for Mobile -->
  <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

  <!-- Bootstrap 5 JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <!-- jQuery -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <!-- DataTables -->
  <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
  
  <script>
    // Sidebar toggle functionality
    document.getElementById('sidebarToggle').addEventListener('click', function() {
      document.getElementById('sidebar').classList.toggle('sidebar-open');
      document.getElementById('sidebarBackdrop').classList.toggle('show');
    });

    // Close sidebar when clicking backdrop
    document.getElementById('sidebarBackdrop').addEventListener('click', function() {
      document.getElementById('sidebar').classList.remove('sidebar-open');
      document.getElementById('sidebarBackdrop').classList.remove('show');
    });

    // User dropdown functionality
    document.getElementById('userDropdownToggle').addEventListener('click', function() {
      document.getElementById('userDropdownMenu').classList.toggle('show');
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
      if (!event.target.closest('.user-dropdown')) {
        document.getElementById('userDropdownMenu').classList.remove('show');
      }
    });

    // Initialize DataTables
    $(document).ready(function() {
      if ($('#dataTableHover').length) {
        $('#dataTableHover').DataTable({
          responsive: true,
          pageLength: 25,
          order: [[0, 'desc']]
        });
      }
    });

    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
      $('.alert').fadeOut();
    }, 5000);
  </script>
</body>
</html>
