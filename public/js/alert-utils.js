function showSwalAlert({type = 'success', title = '', text = '', timer = 2000, showConfirmButton = true, confirmButtonText = 'OK', confirmButtonColor = null}) {
    let icon = type;
    let color = confirmButtonColor;
    if (!color) {
        color = (type === 'success') ? '#28a745' : (type === 'error') ? '#dc3545' : (type === 'warning') ? '#ffc107' : '#0d6efd';
    }
    Swal.fire({
        icon,
        title,
        text,
        timer: showConfirmButton ? undefined : timer,
        showConfirmButton,
        confirmButtonText,
        confirmButtonColor: color
    });
}
window.showSwalAlert = showSwalAlert; 