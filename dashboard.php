<?PHP include 'function.php'; ?>
<?PHP if( !isset($_SESSION['username'])) { print "<script>self.location='?p=restrict';</script>"; } ?>

        <!-- Container Fluid-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap">
            <h1 class="h3 mb-0 fw-bold"><span class="text-primary">Dashboard</span> Overview</h1>
            <ol class="breadcrumb mb-0 bg-white rounded px-3 py-2">
              <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
            </ol>
          </div>

          <!-- Row -->
          <div class="row">
            <!-- Total Quotations -->
            <div class="col-xl-3 col-md-6 mb-4">
              <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                      <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                        Total Quotations</div>
                      <div class="h5 mb-0 font-weight-bold text-gray-800">
                        <?PHP 
                        $total_quotations = numRows($con, "SELECT * FROM `quotation`");
                        echo $total_quotations;
                        ?>
                      </div>
                    </div>
                    <div class="col-auto">
                      <i class="fas fa-file-invoice fa-2x text-gray-300"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- New Quotations -->
            <div class="col-xl-3 col-md-6 mb-4">
              <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                      <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                        New Quotations</div>
                      <div class="h5 mb-0 font-weight-bold text-gray-800">
                        <?PHP 
                        $new_quotations = numRows($con, "SELECT * FROM `quotation` WHERE `status` = 'New'");
                        echo $new_quotations;
                        ?>
                      </div>
                    </div>
                    <div class="col-auto">
                      <i class="fas fa-plus-circle fa-2x text-gray-300"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- In Progress -->
            <div class="col-xl-3 col-md-6 mb-4">
              <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                      <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                        In Progress</div>
                      <div class="h5 mb-0 font-weight-bold text-gray-800">
                        <?PHP 
                        $in_progress = numRows($con, "SELECT * FROM `quotation` WHERE `status` = 'In Progress'");
                        echo $in_progress;
                        ?>
                      </div>
                    </div>
                    <div class="col-auto">
                      <i class="fas fa-clock fa-2x text-gray-300"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Finished -->
            <div class="col-xl-3 col-md-6 mb-4">
              <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                      <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                        Finished</div>
                      <div class="h5 mb-0 font-weight-bold text-gray-800">
                        <?PHP 
                        $finished = numRows($con, "SELECT * FROM `quotation` WHERE `status` = 'Finished'");
                        echo $finished;
                        ?>
                      </div>
                    </div>
                    <div class="col-auto">
                      <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Content Row -->
          <div class="row">
            <!-- Recent Quotations -->
            <div class="col-lg-8 mb-4">
              <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-primary">Recent Quotations</h6>
                  <a class="btn btn-primary btn-sm" href="?p=quotation">
                    <i class="fas fa-arrow-right"></i> View All
                  </a>
                </div>
                <div class="card-body">
                  <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                      <thead>
                        <tr>
                          <th>Customer</th>
                          <th>Status</th>
                          <th>Created Date</th>
                          <th>Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?PHP
                        $SQL_recent = "SELECT * FROM `quotation` ORDER BY `created_date` DESC LIMIT 5";
                        $result_recent = mysqli_query($con, $SQL_recent) or die("Error in query: ".$SQL_recent."<br />".mysqli_error($con));
                        
                        while ( $data_recent = mysqli_fetch_array($result_recent) )
                        {
                          $id_quotation = $data_recent["id_quotation"];
                          $status_class = '';
                          switch($data_recent["status"]) {
                            case 'New': $status_class = 'badge bg-primary'; break;
                            case 'In Progress': $status_class = 'badge bg-warning'; break;
                            case 'Finished': $status_class = 'badge bg-success'; break;
                            case 'Cancelled': $status_class = 'badge bg-danger'; break;
                            default: $status_class = 'badge bg-secondary';
                          }
                        ?>
                        <tr>
                          <td><?PHP echo $data_recent["customer_name"]; ?></td>
                          <td><span class="<?PHP echo $status_class; ?>"><?PHP echo $data_recent["status"]; ?></span></td>
                          <td><?PHP echo date('d/m/Y H:i', strtotime($data_recent["created_date"])); ?></td>
                          <td>
                            <a class="btn btn-warning btn-sm" href="?p=quotation-edit&id_quotation=<?PHP echo $id_quotation; ?>">
                              <i class="fas fa-edit"></i>
                            </a>
                          </td>
                        </tr>
                        <?PHP } ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>

            <!-- Quick Actions -->
            <div class="col-lg-4 mb-4">
              <div class="card shadow mb-4">
                <div class="card-header py-3">
                  <h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6>
                </div>
                <div class="card-body">
                  <div class="d-grid gap-2">
                    <a href="?p=quotation-add" class="btn btn-primary">
                      <i class="fas fa-plus"></i> Add New Quotation
                    </a>
                    <?PHP if($_SESSION["access"] == "admin" || $_SESSION["access"] == "super_admin") { ?>
                    <a href="?p=staff-add" class="btn btn-success">
                      <i class="fas fa-user-plus"></i> Add New User
                    </a>
                    <?PHP } ?>
                    <a href="?p=quotation" class="btn btn-info">
                      <i class="fas fa-list"></i> View All Quotations
                    </a>
                  </div>
                </div>
              </div>

              <!-- System Info -->
              <div class="card shadow mb-4">
                <div class="card-header py-3">
                  <h6 class="m-0 font-weight-bold text-primary">System Information</h6>
                </div>
                <div class="card-body">
                  <div class="row">
                    <div class="col-6">
                      <small class="text-muted">Total Users</small>
                      <div class="h6 mb-0"><?PHP echo numRows($con, "SELECT * FROM `staff`"); ?></div>
                    </div>
                    <div class="col-6">
                      <small class="text-muted">Your Role</small>
                      <div class="h6 mb-0"><?PHP echo ucfirst($_SESSION["access"]); ?></div>
                    </div>
                  </div>
                  <hr>
                  <div class="row">
                    <div class="col-12">
                      <small class="text-muted">Last Login</small>
                      <div class="h6 mb-0"><?PHP echo date('d/m/Y H:i'); ?></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
