function loginUser(e) {
    if (e) {
        e.preventDefault();
    }
    const email = document.getElementById('inputEmail5').value;
    const password = document.getElementById('inputPassword5').value;
    
    fetch('../../controllers/AdminAuth/signAdmin.php', {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `email=${encodeURIComponent(email)}&password=${encodeURIComponent(password)}`
    })
    .then(response => response.text())
    .then(data => {
        //console.log("Server response:", data);
        if (data == "success") {
            window.location.href = "../../admin.php";
        } else {
            document.getElementById('error-message').innerText = data;
            document.getElementById('error-message').style.display = 'block';
        }
    })
    .catch(error => {
        console.error('Fetch error:', error);
    });
    
}
