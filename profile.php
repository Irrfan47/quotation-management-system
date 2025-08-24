<?PHP include 'function.php'; ?>
<?PHP if( !isset($_SESSION['username'])) { print "<script>self.location='?p=restrict';</script>"; } ?>

<?PHP
// Get current user data
$username = $_SESSION['username'];
$SQL_user = "SELECT * FROM `staff` WHERE `username` = '$username'";
$result = mysqli_query($con, $SQL_user) or die("Error in query: ".$SQL_user."<br />".mysqli_error($con));

if (mysqli_num_rows($result) == 0) {
    print "<script>alert('User not found'); window.location.href='?p=dashboard';</script>";
    exit();
}

$user_data = mysqli_fetch_array($result);
?>

        <!-- Container Fluid-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap">
            <h1 class="h3 mb-0 fw-bold"><span class="text-primary">User</span> Profile</h1>
            <ol class="breadcrumb mb-0 bg-white rounded px-3 py-2">
              <li class="breadcrumb-item"><a href="?p=dashboard">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">Profile</li>
            </ol>
          </div>

          <!-- Row -->
          <div class="row">
            <!-- Profile Information -->
            <div class="col-lg-8">
              <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                  <h6 class="mb-0 fw-bold">Profile Information</h6>
                </div>
                <div class="card-body">
                  <form action="" method="POST">
                    <div class="row">
                      <div class="col-md-6">
                        <div class="mb-3">
                          <label for="name" class="form-label">Full Name *</label>
                          <input type="text" class="form-control" name="name" id="name" value="<?PHP echo $user_data["name"]; ?>" required>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="mb-3">
                          <label for="phone" class="form-label">Phone Number</label>
                          <input type="text" class="form-control" name="phone" id="phone" value="<?PHP echo $user_data["phone"]; ?>">
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="mb-3">
                          <label for="username" class="form-label">Username *</label>
                          <input type="text" class="form-control" name="username" id="username" value="<?PHP echo $user_data["username"]; ?>" required>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="mb-3">
                          <label for="access" class="form-label">Access Level</label>
                          <input type="text" class="form-control" value="<?PHP echo ucfirst($user_data["access"]); ?>" readonly>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="mb-3">
                          <label for="password" class="form-label">New Password</label>
                          <input type="password" class="form-control" name="password" id="password" placeholder="Leave blank to keep current password">
                          <small class="text-muted">Leave blank to keep current password</small>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="mb-3">
                          <label for="confirm_password" class="form-label">Confirm New Password</label>
                          <input type="password" class="form-control" name="confirm_password" id="confirm_password" placeholder="Confirm new password">
                        </div>
                      </div>
                    </div>
                    
                    <div class="d-flex justify-content-end">
                      <input type="hidden" name="id_staff" value="<?PHP echo $user_data["id_staff"]; ?>">
                      <input type="hidden" name="act" value="editProfile">
                      <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Profile
                      </button>
                    </div>
                  </form>
                </div>
              </div>
            </div>

            <!-- Profile Summary -->
            <div class="col-lg-4">
              <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                  <h6 class="mb-0 fw-bold">Profile Summary</h6>
                </div>
                <div class="card-body">
                  <div class="text-center mb-4">
                    <div class="avatar-circle mx-auto mb-3">
                      <i class="fas fa-user fa-3x text-primary"></i>
                    </div>
                    <h5 class="mb-1"><?PHP echo $user_data["name"]; ?></h5>
                    <span class="badge bg-primary"><?PHP echo ucfirst($user_data["access"]); ?></span>
                  </div>
                  
                  <div class="row text-center">
                    <div class="col-6">
                      <div class="border-end">
                        <h6 class="mb-1"><?PHP echo numRows($con, "SELECT * FROM `quotation` WHERE `created_by` = '$username'"); ?></h6>
                        <small class="text-muted">Quotations Created</small>
                      </div>
                    </div>
                    <div class="col-6">
                      <h6 class="mb-1"><?PHP echo numRows($con, "SELECT * FROM `quotation` WHERE `modified_by` = '$username'"); ?></h6>
                      <small class="text-muted">Quotations Modified</small>
                    </div>
                  </div>
                  
                  <hr>
                  
                  <div class="mb-3">
                    <small class="text-muted">Member Since</small>
                    <div class="fw-bold"><?PHP echo date('d M Y', strtotime($user_data["created_date"])); ?></div>
                  </div>
                  
                  <div class="mb-3">
                    <small class="text-muted">Last Login</small>
                    <div class="fw-bold">
                      <?PHP 
                      if (!empty($user_data["last_login"]) && $user_data["last_login"] != "0000-00-00 00:00:00") {
                        echo date('d M Y H:i', strtotime($user_data["last_login"]));
                      } else {
                        echo "Never";
                      }
                      ?>
                    </div>
                  </div>
                  
                  <div class="mb-3">
                    <small class="text-muted">Created By</small>
                    <div class="fw-bold"><?PHP echo $user_data["created_by"] ?: "System"; ?></div>
                  </div>
                </div>
              </div>

              <!-- Quick Actions -->
              <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                  <h6 class="mb-0 fw-bold">Quick Actions</h6>
                </div>
                <div class="card-body">
                  <div class="d-grid gap-2">
                    <a href="?p=dashboard" class="btn btn-outline-primary">
                      <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                    <a href="?p=quotation" class="btn btn-outline-success">
                      <i class="fas fa-file-invoice"></i> View Quotations
                    </a>
                    <a href="logout.php" class="btn btn-outline-danger">
                      <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <style>
        .avatar-circle {
          width: 80px;
          height: 80px;
          background: #f8f9fa;
          border-radius: 50%;
          display: flex;
          align-items: center;
          justify-content: center;
          border: 3px solid #e9ecef;
        }
        </style>
