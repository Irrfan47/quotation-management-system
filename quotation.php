<?PHP include 'function.php'; ?>
<?PHP if( !isset($_SESSION['username'])) { print "<script>self.location='?p=restrict';</script>"; } ?>

        <!-- Container Fluid-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap">
            <h1 class="h3 mb-0 fw-bold"><span class="text-primary">Quotation</span> Management</h1>
            <ol class="breadcrumb mb-0 bg-white rounded px-3 py-2">
              <li class="breadcrumb-item"><a href="?p=dashboard">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">Quotation</li>
            </ol>
          </div>

          <!-- Row -->
          <div class="row">
            <!-- DataTable with Hover -->
            <div class="col-lg-12">
              <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white d-flex flex-row align-items-center justify-content-between py-3">
                  <h6 class="mb-0 fw-bold">Quotation List</h6>
                  <a class="btn btn-primary" title="Add" href="javascript:;" data-bs-toggle="modal" data-bs-target="#addQuotationModal"><i class="fa fa-fw fa-plus"></i> Add New Quotation</a>
                </div>
                <div class="card-body">
                  <!-- Status Filter -->
                  <div class="row mb-3">
                    <div class="col-md-3">
                      <label for="status_filter" class="form-label">Filter by Status:</label>
                      <select class="form-select" id="status_filter" onchange="filterByStatus()">
                        <option value="ALL">All Status</option>
                        <option value="New">New</option>
                        <option value="In Progress">In Progress</option>
                        <option value="Finished">Finished</option>
                        <option value="Cancelled">Cancelled</option>
                      </select>
                    </div>
                  </div>
                </div>
                <div class="table-responsive p-3">
                  <table class="table align-middle mb-0 table-hover" id="dataTableHover">
                    <thead class="table-light">
                      <tr>
                        <th>#</th>
                        <th>Customer Name</th>
                        <th>Email</th>
                        <th>Contact Number</th>
                        <th>Request Message</th>
                        <th>Send By</th>
                        <th>Status</th>
                        <th>Quotation Mark</th>
                        <th>Created Date</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tfoot class="table-light">
                      <tr>
                        <th>#</th>
                        <th>Customer Name</th>
                        <th>Email</th>
                        <th>Contact Number</th>
                        <th>Request Message</th>
                        <th>Send By</th>
                        <th>Status</th>
                        <th>Quotation Mark</th>
                        <th>Created Date</th>
                        <th>Action</th>
                      </tr>
                    </tfoot>
                    <tbody>
					
					<?PHP
					$bil = 0;
					
					$SQL_quotation = "SELECT * FROM `quotation` ORDER BY id_quotation DESC";
					$result = mysqli_query($con, $SQL_quotation) or die("Error in query: ".$SQL_quotation."<br />".mysqli_error($con));

					while ( $data	= mysqli_fetch_array($result) )
					{
						$bil++;
						$id_quotation = $data["id_quotation"];
						
						// Status badge class
						$status_class = '';
						switch($data["status"]) {
							case 'New': $status_class = 'badge bg-primary'; break;
							case 'In Progress': $status_class = 'badge bg-warning'; break;
							case 'Finished': $status_class = 'badge bg-success'; break;
							case 'Cancelled': $status_class = 'badge bg-danger'; break;
							default: $status_class = 'badge bg-secondary';
						}
					?>
                      <tr>
                        <td><?PHP echo $bil; ?></td>
                        <td><?PHP echo $data["customer_name"]; ?></td>
                        <td><?PHP echo $data["email"]; ?></td>
                        <td><?PHP echo $data["contact_number"]; ?></td>
                        <td><?PHP echo $data["request_message"]; ?></td>
                        <td><?PHP echo $data["send_by"]; ?></td>
                        <td><span class="<?PHP echo $status_class; ?>"><?PHP echo $data["status"]; ?></span></td>
                        <td><?PHP echo $data["quotation_mark"]; ?></td>
                        <td><?PHP echo date('d/m/Y H:i', strtotime($data["created_date"])); ?></td>
                        <td>
                          <span class="btn-group">
                            <a class="btn btn-warning btn-sm" title="Edit" href="javascript:;" onclick="location.href='?p=quotation-edit&id_quotation=<?PHP echo $id_quotation; ?>'"><i class="fa fa-edit"></i></a>
                            <button type="button" class="btn btn-danger btn-sm" title="Remove" data-bs-toggle="modal" data-bs-target="#quotation_delete<?PHP echo $id_quotation; ?>"><i class="fa fa-times"></i></button>
                          </span>
                        </td>
                      </tr>
                      
                      <!-- Modal Delete Quotation -->
                      <div class="modal fade" id="quotation_delete<?PHP echo $id_quotation; ?>" tabindex="-1" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h5 class="modal-title" id="exampleModalCenterTitle">Confirmation!</h5>
                              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                              Do you really want to remove this quotation?
                            </div>
                            <div class="modal-footer">
                              <form name="myForm" id="myForm" action="" method="POST">
                                <input type="hidden" name="id_quotation" value="<?PHP echo $id_quotation; ?>">
                                <input type="hidden" name="act" value="delQuotation">
                                <button name="delete_quotation" type="submit" class="btn btn-danger"><i class="fa fa-check fa-large"></i> Yes</button>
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

        <!-- Add Quotation Modal -->
        <div class="modal fade" id="addQuotationModal" tabindex="-1" aria-labelledby="addQuotationModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="addQuotationModalLabel">Add New Quotation</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <form action="" method="POST">
                <div class="modal-body">
                  <div class="row">
                    <div class="col-md-6">
                      <div class="mb-3">
                        <label for="customer_name" class="form-label">Customer Name *</label>
                        <input type="text" class="form-control" name="customer_name" id="customer_name" required>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" id="email">
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="mb-3">
                        <label for="contact_number" class="form-label">Contact Number</label>
                        <input type="text" class="form-control" name="contact_number" id="contact_number">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="mb-3">
                        <label for="send_by" class="form-label">Send By</label>
                        <select class="form-select" name="send_by" id="send_by">
                          <option value="">Select...</option>
                          <option value="Website">Website</option>
                          <option value="Phone">Phone</option>
                          <option value="Email">Email</option>
                          <option value="Walk-in">Walk-in</option>
                          <option value="Referral">Referral</option>
                        </select>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" name="status" id="status">
                          <option value="New">New</option>
                          <option value="In Progress">In Progress</option>
                          <option value="Finished">Finished</option>
                          <option value="Cancelled">Cancelled</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="mb-3">
                        <label for="quotation_mark" class="form-label">Quotation Mark</label>
                        <input type="text" class="form-control" name="quotation_mark" id="quotation_mark" placeholder="e.g., High Priority, Standard">
                      </div>
                    </div>
                  </div>
                  <div class="mb-3">
                    <label for="request_message" class="form-label">Request Message</label>
                    <textarea class="form-control" name="request_message" id="request_message" rows="4" placeholder="Enter customer request details (optional)"></textarea>
                  </div>
                </div>
                <div class="modal-footer">
                  <input type="hidden" name="act" value="addQuotation">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                  <button type="submit" class="btn btn-primary">Add Quotation</button>
                </div>
              </form>
            </div>
          </div>
        </div>

        <script>
        function filterByStatus() {
          const status = document.getElementById('status_filter').value;
          const table = document.getElementById('dataTableHover');
          const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
          
          for (let i = 0; i < rows.length; i++) {
            const statusCell = rows[i].cells[6]; // Status column
            const statusText = statusCell.textContent.trim();
            
            if (status === 'ALL' || statusText === status) {
              rows[i].style.display = '';
            } else {
              rows[i].style.display = 'none';
            }
          }
        }
        </script>
