<?PHP include 'function.php'; ?>
<?PHP if( !isset($_SESSION['username'])) { print "<script>self.location='?p=restrict';</script>"; } ?>

<?PHP
$id_quotation = (isset($_GET['id_quotation'])) ? trim($_GET['id_quotation']) : '';

if (empty($id_quotation)) {
    print "<script>alert('Invalid quotation ID'); window.location.href='?p=quotation';</script>";
    exit();
}

// Get quotation data
$SQL_quotation = "SELECT * FROM `quotation` WHERE `id_quotation` = '$id_quotation'";
$result = mysqli_query($con, $SQL_quotation) or die("Error in query: ".$SQL_quotation."<br />".mysqli_error($con));

if (mysqli_num_rows($result) == 0) {
    print "<script>alert('Quotation not found'); window.location.href='?p=quotation';</script>";
    exit();
}

$data = mysqli_fetch_array($result);
?>

        <!-- Container Fluid-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap">
            <h1 class="h3 mb-0 fw-bold"><span class="text-primary">Edit</span> Quotation</h1>
            <ol class="breadcrumb mb-0 bg-white rounded px-3 py-2">
              <li class="breadcrumb-item"><a href="?p=dashboard">Home</a></li>
              <li class="breadcrumb-item"><a href="?p=quotation">Quotation</a></li>
              <li class="breadcrumb-item active" aria-current="page">Edit</li>
            </ol>
          </div>

          <!-- Row -->
          <div class="row">
            <div class="col-lg-12">
              <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                  <h6 class="mb-0 fw-bold">Edit Quotation - <?PHP echo $data["customer_name"]; ?></h6>
                </div>
                <div class="card-body">
                  <form action="" method="POST">
                    <div class="row">
                      <div class="col-md-6">
                        <div class="mb-3">
                          <label for="customer_name" class="form-label">Customer Name *</label>
                          <input type="text" class="form-control" name="customer_name" id="customer_name" value="<?PHP echo $data["customer_name"]; ?>" required>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="mb-3">
                          <label for="email" class="form-label">Email</label>
                          <input type="email" class="form-control" name="email" id="email" value="<?PHP echo $data["email"]; ?>">
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="mb-3">
                          <label for="contact_number" class="form-label">Contact Number</label>
                          <input type="text" class="form-control" name="contact_number" id="contact_number" value="<?PHP echo $data["contact_number"]; ?>">
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="mb-3">
                          <label for="send_by" class="form-label">Send By</label>
                          <select class="form-select" name="send_by" id="send_by">
                            <option value="">Select...</option>
                            <option value="Website" <?PHP echo ($data["send_by"] == "Website") ? "selected" : ""; ?>>Website</option>
                            <option value="Phone" <?PHP echo ($data["send_by"] == "Phone") ? "selected" : ""; ?>>Phone</option>
                            <option value="Email" <?PHP echo ($data["send_by"] == "Email") ? "selected" : ""; ?>>Email</option>
                            <option value="Walk-in" <?PHP echo ($data["send_by"] == "Walk-in") ? "selected" : ""; ?>>Walk-in</option>
                            <option value="Referral" <?PHP echo ($data["send_by"] == "Referral") ? "selected" : ""; ?>>Referral</option>
                          </select>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="mb-3">
                          <label for="status" class="form-label">Status</label>
                          <select class="form-select" name="status" id="status">
                            <option value="New" <?PHP echo ($data["status"] == "New") ? "selected" : ""; ?>>New</option>
                            <option value="In Progress" <?PHP echo ($data["status"] == "In Progress") ? "selected" : ""; ?>>In Progress</option>
                            <option value="Finished" <?PHP echo ($data["status"] == "Finished") ? "selected" : ""; ?>>Finished</option>
                            <option value="Cancelled" <?PHP echo ($data["status"] == "Cancelled") ? "selected" : ""; ?>>Cancelled</option>
                          </select>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="mb-3">
                          <label for="quotation_mark" class="form-label">Quotation Mark</label>
                          <input type="text" class="form-control" name="quotation_mark" id="quotation_mark" value="<?PHP echo $data["quotation_mark"]; ?>" placeholder="e.g., High Priority, Standard">
                        </div>
                      </div>
                    </div>
                    <div class="mb-3">
                      <label for="request_message" class="form-label">Request Message</label>
                      <textarea class="form-control" name="request_message" id="request_message" rows="4" placeholder="Enter customer request details (optional)"><?PHP echo $data["request_message"]; ?></textarea>
                    </div>
                    
                    <!-- Additional Information -->
                    <div class="row">
                      <div class="col-md-6">
                        <div class="mb-3">
                          <label class="form-label">Created Date</label>
                          <input type="text" class="form-control" value="<?PHP echo date('d/m/Y H:i', strtotime($data["created_date"])); ?>" readonly>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="mb-3">
                          <label class="form-label">Created By</label>
                          <input type="text" class="form-control" value="<?PHP echo $data["created_by"]; ?>" readonly>
                        </div>
                      </div>
                    </div>
                    
                    <?PHP if (!empty($data["modified_date"])) { ?>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="mb-3">
                          <label class="form-label">Last Modified</label>
                          <input type="text" class="form-control" value="<?PHP echo date('d/m/Y H:i', strtotime($data["modified_date"])); ?>" readonly>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="mb-3">
                          <label class="form-label">Modified By</label>
                          <input type="text" class="form-control" value="<?PHP echo $data["modified_by"]; ?>" readonly>
                        </div>
                      </div>
                    </div>
                    <?PHP } ?>
                    
                    <div class="d-flex justify-content-between">
                      <a href="?p=quotation" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to List
                      </a>
                      <div>
                        <input type="hidden" name="id_quotation" value="<?PHP echo $id_quotation; ?>">
                        <input type="hidden" name="act" value="editQuotation">
                        <button type="submit" class="btn btn-primary">
                          <i class="fas fa-save"></i> Update Quotation
                        </button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
