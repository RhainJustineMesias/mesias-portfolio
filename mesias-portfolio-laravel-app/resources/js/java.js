document.getElementById('toggle-bio').addEventListener('click', function() {
    var bio = document.getElementById('bio');
    if (bio.style.display === 'none') {
        bio.style.display = 'block';
    } else {
        bio.style.display = 'none';
    }
});

// Contact Form Submission (Basic)
document.getElementById('contact-form').addEventListener('submit', function(event) {
    event.preventDefault();
    
    var name = document.getElementById('name').value;
    var email = document.getElementById('email').value;
    var message = document.getElementById('message').value;
    
    alert(`Message Sent!\nName: ${name}\nEmail: ${email}\nMessage: ${message}`);
    
    // Clear the form after submission
    document.getElementById('contact-form').reset();
});
