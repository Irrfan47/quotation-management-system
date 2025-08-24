<?PHP include 'function.php'; ?>
<?PHP if( !isset($_SESSION['username'])) { print "<script>self.location='?p=restrict';</script>"; } ?>

        <!-- Container Fluid-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap">
            <h1 class="h3 mb-0 fw-bold">User <span class="text-primary">Management</span></h1>
            <ol class="breadcrumb mb-0 bg-white rounded px-3 py-2">
              <li class="breadcrumb-item"><a href="?p=dashboard">Home</a></li>
              <li class="breadcrumb-item">User Management</li>
              <li class="breadcrumb-item active" aria-current="page">List</li>
            </ol>
          </div>
          <div class="row">
            <div class="col-lg-12">
              <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white d-flex flex-row align-items-center justify-content-between py-3">
                  <h6 class="mb-0 fw-bold">Users</h6>
                  <a class="btn btn-primary" title="Add" href="javascript:;" data-bs-toggle="modal" data-bs-target="#addStaffModal"><i class="fa fa-fw fa-plus"></i> Add New User</a>
                </div>
                <div class="table-responsive p-3">
                  <table class="table align-middle mb-0 table-hover" id="dataTableHover">
                    <thead class="table-light">
                      <tr>
                        <th>#</th>
                        <th>Staff Name</th>
                        <th>Phone</th>
                        <th>Username</th>
                        <th>Level</th>
                        <th>Last Login</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tfoot class="table-light">
                      <tr>
                        <th>#</th>
                        <th>Staff Name</th>
                        <th>Phone</th>
                        <th>Username</th>
                        <th>Level</th>
                        <th>Last Login</th>
                        <th>Action</th>
                      </tr>
                    </tfoot>
                    <tbody>
                    <?PHP
                    $bil = 0;
                    $pm = "";
                    $SQL_ahli = "SELECT * FROM `staff` ORDER BY `id_staff` DESC";
                    $result = mysqli_query($con, $SQL_ahli) or die("Error in query: ".$SQL_ahli."<br />".mysqli_error($con));
                    while ( $data = mysqli_fetch_array($result) ) {
                      $bil++;
                      $id_staff = $data["id_staff"];
                      
                      // Access level badge class
                      $access_class = '';
                      switch($data["access"]) {
                        case 'admin': $access_class = 'badge bg-danger'; break;
                        case 'super_admin': $access_class = 'badge bg-dark'; break;
                        case 'staff': $access_class = 'badge bg-primary'; break;
                        case 'technical': $access_class = 'badge bg-warning'; break;
                        default: $access_class = 'badge bg-secondary';
                      }
                    ?>
                      <tr>
                        <td><?PHP echo $bil; ?></td>
                        <td><?PHP echo $data["name"]; ?></td>
                        <td><?PHP echo $data["phone"]; ?></td>
                        <td><?PHP echo $data["username"]; ?></td>
                        <td><span class="<?PHP echo $access_class; ?>"><?PHP echo ucfirst($data["access"]); ?></span></td>
                        <td>
                          <?PHP 
                          if (!empty($data["last_login"]) && $data["last_login"] != "0000-00-00 00:00:00") {
                            echo date('d/m/Y H:i', strtotime($data["last_login"]));
                          } else {
                            echo "<span class='text-muted'>Never</span>";
                          }
                          ?>
                        </td>
                        <td>
                          <span class="btn-group">
                            <a class="btn btn-warning btn-sm" title="Edit" href="javascript:;" data-bs-toggle="modal" data-bs-target="#editStaffModal<?PHP echo $id_staff; ?>"><i class="fa fa-edit"></i></a>
                            <?PHP if($data["username"] != $_SESSION['username']) { ?>
                            <button type="button" class="btn btn-danger btn-sm" title="Remove" data-bs-toggle="modal" data-bs-target="#staff_delete<?PHP echo $id_staff; ?>"><i class="fa fa-times"></i></button>
                            <?PHP } ?>
                          </span>
                        </td>
                      </tr>
                      
                      <!-- Modal Edit Staff -->
                      <div class="modal fade" id="editStaffModal<?PHP echo $id_staff; ?>" tabindex="-1" aria-labelledby="editStaffModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h5 class="modal-title" id="editStaffModalLabel">Edit User - <?PHP echo $data["name"]; ?></h5>
                              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form action="" method="POST">
                              <div class="modal-body">
                                <div class="mb-3">
                                  <label for="name<?PHP echo $id_staff; ?>" class="form-label">Staff Name *</label>
                                  <input type="text" class="form-control" name="name" id="name<?PHP echo $id_staff; ?>" value="<?PHP echo $data["name"]; ?>" required>
                                </div>
                                <div class="mb-3">
                                  <label for="phone<?PHP echo $id_staff; ?>" class="form-label">Phone</label>
                                  <input type="text" class="form-control" name="phone" id="phone<?PHP echo $id_staff; ?>" value="<?PHP echo $data["phone"]; ?>">
                                </div>
                                <div class="mb-3">
                                  <label for="username<?PHP echo $id_staff; ?>" class="form-label">Username *</label>
                                  <input type="text" class="form-control" name="username" id="username<?PHP echo $id_staff; ?>" value="<?PHP echo $data["username"]; ?>" required>
                                </div>
                                <div class="mb-3">
                                  <label for="password<?PHP echo $id_staff; ?>" class="form-label">Password</label>
                                  <input type="password" class="form-control" name="password" id="password<?PHP echo $id_staff; ?>" placeholder="Leave blank to keep current password">
                                  <small class="text-muted">Leave blank to keep current password</small>
                                </div>
                                <div class="mb-3">
                                  <label for="access<?PHP echo $id_staff; ?>" class="form-label">Access Level *</label>
                                  <select class="form-select" name="access" id="access<?PHP echo $id_staff; ?>" required>
                                    <option value="staff" <?PHP echo ($data["access"] == "staff") ? "selected" : ""; ?>>Staff</option>
                                    <option value="technical" <?PHP echo ($data["access"] == "technical") ? "selected" : ""; ?>>Technical</option>
                                    <option value="admin" <?PHP echo ($data["access"] == "admin") ? "selected" : ""; ?>>Admin</option>
                                    <option value="super_admin" <?PHP echo ($data["access"] == "super_admin") ? "selected" : ""; ?>>Super Admin</option>
                                  </select>
                                </div>
                              </div>
                              <div class="modal-footer">
                                <input type="hidden" name="id_staff" value="<?PHP echo $id_staff; ?>">
                                <input type="hidden" name="act" value="editStaff">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary">Update User</button>
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>
                      
                      <!-- Modal Delete Staff -->
                      <div class="modal fade" id="staff_delete<?PHP echo $id_staff; ?>" tabindex="-1" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h5 class="modal-title" id="exampleModalCenterTitle">Confirmation!</h5>
                              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                              Do you really want to remove this user?
                            </div>
                            <div class="modal-footer">
                              <form name="myForm" id="myForm" action="" method="POST">
                                <input type="hidden" name="id_staff" value="<?PHP echo $id_staff; ?>">
                                <input type="hidden" name="act" value="delStaff">
                                <button name="delete_dept" type="submit" class="btn btn-danger"><i class="fa fa-check fa-large"></i> Yes</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                              </form>
                            </div>
                          </div>
                        </div>
                      </div>
                    <?PHP } ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Add Staff Modal -->
        <div class="modal fade" id="addStaffModal" tabindex="-1" aria-labelledby="addStaffModalLabel" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="addStaffModalLabel">Add New User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <form action="" method="POST">
                <div class="modal-body">
                  <div class="mb-3">
                    <label for="name" class="form-label">Staff Name *</label>
                    <input type="text" class="form-control" name="name" id="name" required>
                  </div>
                  <div class="mb-3">
                    <label for="phone" class="form-label">Phone</label>
                    <input type="text" class="form-control" name="phone" id="phone">
                  </div>
                  <div class="mb-3">
                    <label for="username" class="form-label">Username *</label>
                    <input type="text" class="form-control" name="username" id="username" required>
                  </div>
                  <div class="mb-3">
                    <label for="password" class="form-label">Password *</label>
                    <input type="password" class="form-control" name="password" id="password" required>
                  </div>
                  <div class="mb-3">
                    <label for="access" class="form-label">Access Level *</label>
                    <select class="form-select" name="access" id="access" required>
                      <option value="">Select...</option>
                      <option value="staff">Staff</option>
                      <option value="technical">Technical</option>
                      <option value="admin">Admin</option>
                      <option value="super_admin">Super Admin</option>
                    </select>
                  </div>
                </div>
                <div class="modal-footer">
                  <input type="hidden" name="act" value="addStaff">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                  <button type="submit" class="btn btn-primary">Add User</button>
                </div>
              </form>
            </div>
          </div>
        </div>
