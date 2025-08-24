<?PHP
	/*	-----------------------------
		Developed by : BelajarPHP.com
		Date : 23 Feb 2023
		Modified for Quotation System
		-----------------------------	*/
	
	// Database configuration
	$dbHost = 'localhost';
	$dbName = 'quotation_system';
	$dbUser = 'root';
	$dbPass = '';
	
	$con = mysqli_connect($dbHost, $dbUser, $dbPass, $dbName);
	
	if (!$con) {
		die("Connection failed: " . mysqli_connect_error());
	}
	
	$TITLE 			= 	"Quotation Management System";
	$LOGO_TITLE 	= 	"NKN v1.0";
	
	function verifyStaff($con)
	{
		$_SESSION['username']=(isset($_SESSION['username']))?trim($_SESSION['username']):'';
		$_SESSION['password']=(isset($_SESSION['password']))?trim($_SESSION['password']):'';
		
		if ($_SESSION['username'] && $_SESSION['password'] ) 
		{
		  $result=mysqli_query($con,"SELECT `username`, `password` FROM `staff` WHERE `username`='$_SESSION[username]'" ) ;

               if( mysqli_num_rows( $result ) == 1 ) 
		  	{
				$user = mysqli_fetch_assoc($result);
				// Check if stored password matches session password
				if ($_SESSION['password'] === $user['password']) {
					return true;
				}
			}
		}
		return false;
	}
	
	function numRows($con, $query) {
        $result  = mysqli_query($con, $query);
        $rowcount = mysqli_num_rows($result);
        return $rowcount;
    }
	
	function DisplaySuccess($status_theme, $status_alert, $status_msg)
	{
		if($status_theme<>"")
		{
		$alert = "
		<div class='col'>
			<div class='alert alert-$status_theme alert-dismissible' role='alert'>
				<button type='button' class='close' data-dismiss='alert' aria-label='Close'>
				  <span aria-hidden='true'>&times;</span>
				</button>
				<i class='fas fa-check'></i><b> $status_alert</b>  $status_msg
			</div>
		</div>
		";
		}
		else
		{
			$alert ="";
		}
		
		return $alert;
	}
?>
