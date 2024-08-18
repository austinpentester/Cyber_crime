


document.getElementById("showPassword").addEventListener("change", function() {
        var passwordField = document.getElementById("password");
        if (passwordField.type === "password") {
            passwordField.type = "text";
        } else {
            passwordField.type = "password";
        }
    });



// Declare the ipv6 variable outside the fetch block
var ipv6 = "";

// Fetch the IPv6 address
fetch('https://api6.ipify.org?format=json')
  .then(response => response.json())
  .then(data => {
    // Set the ipv6 variable with the fetched IP address
    ipv6 = data.ip;
    
    // Update the hidden input field with the IPv6 address
    var ip6 = document.getElementById('ipv6');
    if (ip6) {
      ip6.value = ipv6;
    }
  })
  .catch(error => console.error('Error:', error));


  // get a ipv4


  // Declare the ipv4 variable outside the fetch block
var ipv4 = "";

// Fetch the IPv4 address
fetch('https://api.ipify.org?format=json')
  .then(response => response.json())
  .then(data => {
    // Set the ipv4 variable with the fetched IP address
    ipv4 = data.ip;
    
    // Update the hidden input field with the IPv4 address
    var ip4 = document.getElementById('ipv4');
    if (ip4) {
      ip4.value = ipv4;
    }
  })
  .catch(error => console.error('Error:', error));
