<!DOCTYPE html>
<html>
<head>
    <title>Email and Contact Validation</title>

    <script>
        function validate() {
            // Email validation
            var email = document.getElementById("email").value;
            var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (email == "") 
                {
                alert("Please enter Email ID");
                return false;
                }
            if (!emailPattern.test(email)) {
                alert("Please enter a valid Email ID");
                return false;
            }

            // Contact number validation
            var contact = document.getElementById("contact").value;

            if (contact == "") {
                alert("Please enter Contact Number");
                return false;
            }
            if (isNaN(contact) || contact.length != 10) {
                alert("Contact number must be numeric and contain exactly 10 digits");
                return false;
            }

            alert("Validation Successful");
            return true;
        }
    </script>
</head>

<body>
    <h2>User Validation Form</h2>

    <form onsubmit="return validate()">
        Email ID:
        <input type="text" id="email"><br><br>

        Contact No:
        <input type="text" id="contact"><br><br>

        <input type="submit" value="Submit">
    </form>
</body>
</html>
