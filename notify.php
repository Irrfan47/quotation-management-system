<?php
// Notification system for the quotation management system
function createAlert($title, $message, $type = 'info', $dismissible = true, $autoHide = false, $appendTo = 'body') {
    $dismissibleClass = $dismissible ? 'alert-dismissible' : '';
    $dismissibleButton = $dismissible ? '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' : '';
    
    $alert = "
    <div class='alert alert-$type $dismissibleClass' role='alert'>
        $dismissibleButton
        <strong>$title</strong> $message
    </div>
    ";
    
    if ($autoHide) {
        $alert .= "<script>setTimeout(function(){ $('.alert').fadeOut(); }, 5000);</script>";
    }
    
    return $alert;
}

// JavaScript function for creating alerts
?>
<script>
function createAlert(title, message, type = 'info', dismissible = true, autoHide = false, appendTo = 'body') {
    const dismissibleClass = dismissible ? 'alert-dismissible' : '';
    const dismissibleButton = dismissible ? '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' : '';
    
    const alert = `
        <div class="alert alert-${type} ${dismissibleClass}" role="alert">
            ${dismissibleButton}
            <strong>${title}</strong> ${message}
        </div>
    `;
    
    if (appendTo === 'body') {
        document.body.insertAdjacentHTML('afterbegin', alert);
    } else {
        const target = document.getElementById(appendTo);
        if (target) {
            target.insertAdjacentHTML('afterbegin', alert);
        }
    }
    
    if (autoHide) {
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);
    }
}

// Function to show success message
function showSuccess(message) {
    createAlert('Success!', message, 'success', true, true);
}

// Function to show error message
function showError(message) {
    createAlert('Error!', message, 'danger', true, true);
}

// Function to show warning message
function showWarning(message) {
    createAlert('Warning!', message, 'warning', true, true);
}

// Function to show info message
function showInfo(message) {
    createAlert('Info!', message, 'info', true, true);
}
</script>
