<?PHP
$act 	= (isset($_REQUEST['act'])) ? trim($_REQUEST['act']) : '';	

// Staff Management Functions
if($act == "delStaff")
{
	$id_staff		= (isset($_POST['id_staff'])) ? trim($_POST['id_staff']) : '';	
	
	$SQL_delete = " DELETE FROM `staff` WHERE `id_staff` =  '$id_staff' ";
	$result = mysqli_query($con, $SQL_delete) or die("Error in query: ".$SQL_delete."<br />".mysqli_error($con));
	
	print "<script>createAlert('','','Success! Successfully Deleted.','success',true,true,'pageMessages');</script>";
}

if($act == "addStaff")
{
	$name = (isset($_POST['name'])) ? trim($_POST['name']) : '';
	$phone = (isset($_POST['phone'])) ? trim($_POST['phone']) : '';
	$username = (isset($_POST['username'])) ? trim($_POST['username']) : '';
	$password = (isset($_POST['password'])) ? trim($_POST['password']) : '';
	$access = (isset($_POST['access'])) ? trim($_POST['access']) : 'staff';
	
	// Hash the password
	$hashed_password = password_hash($password, PASSWORD_DEFAULT);
	
	$SQL_insert = "
	INSERT INTO `staff`(`name`, `phone`, `username`, `password`, `access`, `created_by`) 
	VALUES ('$name', '$phone', '$username', '$hashed_password', '$access', '".$_SESSION['username']."')
	";	
										
	$result = mysqli_query($con, $SQL_insert) or die("Error in query: ".$SQL_insert."<br />".mysqli_error($con));
	
	print "<script>createAlert('','','Success! Staff Added Successfully.','success',true,true,'pageMessages');</script>";
	print "<script>setTimeout(function(){ window.location.href = 'page.php?p=staff'; }, 1500);</script>";
}

if($act == "editStaff")
{
	$id_staff = (isset($_POST['id_staff'])) ? trim($_POST['id_staff']) : '';
	$name = (isset($_POST['name'])) ? trim($_POST['name']) : '';
	$phone = (isset($_POST['phone'])) ? trim($_POST['phone']) : '';
	$username = (isset($_POST['username'])) ? trim($_POST['username']) : '';
	$password = (isset($_POST['password'])) ? trim($_POST['password']) : '';
	$access = (isset($_POST['access'])) ? trim($_POST['access']) : '';
	
	$SQL_update = " 
	UPDATE
		`staff`
	SET
		`name` = '$name',
		`phone` = '$phone',
		`username` = '$username',
		`access` = '$access',
		`modified_date` = NOW(),
		`modified_by` = '".$_SESSION['username']."'
	WHERE
		`id_staff` = $id_staff
	";	
	
	// Update password only if provided
	if (!empty($password)) {
		$hashed_password = password_hash($password, PASSWORD_DEFAULT);
		$SQL_update = " 
		UPDATE
			`staff`
		SET
			`name` = '$name',
			`phone` = '$phone',
			`username` = '$username',
			`password` = '$hashed_password',
			`access` = '$access',
			`modified_date` = NOW(),
			`modified_by` = '".$_SESSION['username']."'
		WHERE
			`id_staff` = $id_staff
		";
	}
										
	$result = mysqli_query($con, $SQL_update) or die("Error in query: ".$SQL_update."<br />".mysqli_error($con));
	
	print "<script>createAlert('','','Success! Staff Updated Successfully.','success',true,true,'pageMessages');</script>";
}

if($act == "editProfile")
{
	$id_staff = (isset($_POST['id_staff'])) ? trim($_POST['id_staff']) : '';
	$name = (isset($_POST['name'])) ? trim($_POST['name']) : '';
	$phone = (isset($_POST['phone'])) ? trim($_POST['phone']) : '';
	$username = (isset($_POST['username'])) ? trim($_POST['username']) : '';
	$password = (isset($_POST['password'])) ? trim($_POST['password']) : '';
	
	$SQL_update = " 
	UPDATE
		`staff`
	SET
		`name` = '$name',
		`phone` = '$phone',
		`username` = '$username',
		`modified_date` = NOW(),
		`modified_by` = '".$_SESSION['username']."'
	WHERE
		`id_staff` = $id_staff
	";	
	
	// Update password only if provided
	if (!empty($password)) {
		$hashed_password = password_hash($password, PASSWORD_DEFAULT);
		$SQL_update = " 
		UPDATE
			`staff`
		SET
			`name` = '$name',
			`phone` = '$phone',
			`username` = '$username',
			`password` = '$hashed_password',
			`modified_date` = NOW(),
			`modified_by` = '".$_SESSION['username']."'
		WHERE
			`id_staff` = $id_staff
		";
	}
										
	$result = mysqli_query($con, $SQL_update) or die("Error in query: ".$SQL_update."<br />".mysqli_error($con));
	
	// Update session variables
	$_SESSION['name'] = $name;
	$_SESSION['username'] = $username;
	
	print "<script>createAlert('','','Success! Profile Updated Successfully.','success',true,true,'pageMessages');</script>";
}

// Quotation Management Functions
if($act == "delQuotation")
{
	$id_quotation	= (isset($_POST['id_quotation'])) ? trim($_POST['id_quotation']) : '';	
	
	$SQL_delete = " DELETE FROM `quotation` WHERE `id_quotation` =  '$id_quotation' ";
	$result = mysqli_query($con, $SQL_delete) or die("Error in query: ".$SQL_delete."<br />".mysqli_error($con));
	
	print "<script>createAlert('','','Success! Successfully Deleted.','success',true,true,'pageMessages');</script>";
}

if($act == "addQuotation")
{
	$customer_name = (isset($_POST['customer_name'])) ? trim($_POST['customer_name']) : '';
	$email = (isset($_POST['email'])) ? trim($_POST['email']) : '';
	$contact_number = (isset($_POST['contact_number'])) ? trim($_POST['contact_number']) : '';
	$request_message = (isset($_POST['request_message'])) ? trim($_POST['request_message']) : '';
	$send_by = (isset($_POST['send_by'])) ? trim($_POST['send_by']) : '';
	$status = (isset($_POST['status'])) ? trim($_POST['status']) : 'New';
	$quotation_mark = (isset($_POST['quotation_mark'])) ? trim($_POST['quotation_mark']) : '';
	
	// Validate required field
	if (empty($customer_name)) {
		print "<script>createAlert('','','Error! Customer name is required.','danger',true,true,'pageMessages');</script>";
		exit();
	}
	
	// Set default values for empty fields
	$email = empty($email) ? 'N/A' : $email;
	$contact_number = empty($contact_number) ? 'N/A' : $contact_number;
	$request_message = empty($request_message) ? 'No message provided' : $request_message;
	$send_by = empty($send_by) ? 'Not specified' : $send_by;
	$quotation_mark = empty($quotation_mark) ? 'Standard' : $quotation_mark;
	
	$SQL_insert = "
	INSERT INTO `quotation`(`customer_name`, `email`, `contact_number`, `request_message`, `send_by`, `status`, `quotation_mark`, `created_by`) 
	VALUES ('$customer_name', '$email', '$contact_number', '$request_message', '$send_by', '$status', '$quotation_mark', '".$_SESSION['username']."')
	";	
										
	$result = mysqli_query($con, $SQL_insert) or die("Error in query: ".$SQL_insert."<br />".mysqli_error($con));
	
	print "<script>createAlert('','','Success! Quotation Added Successfully.','success',true,true,'pageMessages');</script>";
	print "<script>setTimeout(function(){ window.location.href = 'page.php?p=quotation'; }, 1500);</script>";
}

if($act == "editQuotation")
{
	$id_quotation = (isset($_POST['id_quotation'])) ? trim($_POST['id_quotation']) : '';
	$customer_name = (isset($_POST['customer_name'])) ? trim($_POST['customer_name']) : '';
	$email = (isset($_POST['email'])) ? trim($_POST['email']) : '';
	$contact_number = (isset($_POST['contact_number'])) ? trim($_POST['contact_number']) : '';
	$request_message = (isset($_POST['request_message'])) ? trim($_POST['request_message']) : '';
	$send_by = (isset($_POST['send_by'])) ? trim($_POST['send_by']) : '';
	$status = (isset($_POST['status'])) ? trim($_POST['status']) : '';
	$quotation_mark = (isset($_POST['quotation_mark'])) ? trim($_POST['quotation_mark']) : '';
	
	// Validate required field
	if (empty($customer_name)) {
		print "<script>createAlert('','','Error! Customer name is required.','danger',true,true,'pageMessages');</script>";
		exit();
	}
	
	// Set default values for empty fields
	$email = empty($email) ? 'N/A' : $email;
	$contact_number = empty($contact_number) ? 'N/A' : $contact_number;
	$request_message = empty($request_message) ? 'No message provided' : $request_message;
	$send_by = empty($send_by) ? 'Not specified' : $send_by;
	$quotation_mark = empty($quotation_mark) ? 'Standard' : $quotation_mark;
	
	$SQL_update = " 
	UPDATE
		`quotation`
	SET
		`customer_name` = '$customer_name',
		`email` = '$email',
		`contact_number` = '$contact_number',
		`request_message` = '$request_message',
		`send_by` = '$send_by',
		`status` = '$status',
		`quotation_mark` = '$quotation_mark',
		`modified_date` = NOW(),
		`modified_by` = '".$_SESSION['username']."'
	WHERE
		`id_quotation` = $id_quotation
	";	
										
	$result = mysqli_query($con, $SQL_update) or die("Error in query: ".$SQL_update."<br />".mysqli_error($con));
	
	print "<script>createAlert('','','Success! Quotation Updated Successfully.','success',true,true,'pageMessages');</script>";
}
?>
