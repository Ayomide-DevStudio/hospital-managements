// document.addEventListener('DOMContentLoaded', function() {
//   var emailInput = document.getElementById('email');

//   // Event listener for the input change
//   emailInput.addEventListener('input', function() {
//       var email = emailInput.value.trim();

//       if (email.length === 0) {
//           hideError();
//           return;
//       }

//       // AJAX request to check if name exists
//       var xhr = new XMLHttpRequest();
//       xhr.open('POST', 'general_payments.php', true);
//       xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
//       xhr.onload = function() {
//           if (xhr.status === 200) {
//               var response = xhr.responseText;
//               if (response === 'existed') {
//                   generatePatientId(email);
//               } else {
//                   showError("Email does not exist!");
//               }
//           } else {
//               showError("Error checking email... Please try again");
//           }
//       };
//       xhr.onerror = function() {
//           showError("Error checking email... Please try again, could be a connection issue.");
//       };
//       xhr.send('name=' + encodeURIComponent(email));
//   });
// });


// function generatePatientId(email) {
//     var xhr = new XMLHttpRequest();
//     xhr.open('POST', 'process.php', true); // Adjusted URL to match PHP function
//     xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
//     xhr.onload = function() {
//         if (xhr.status === 200) {
//             var response = JSON.parse(xhr.responseText);
//             if (response.success) {
//                 displayId(response.patient_id);
//             } else {
//                 showError("Patient ID generation failed!");
//             }
//         } else {
//             showError("Error generating patient ID... Please try again");
//         }
//     };
//     xhr.onerror = function() {
//         showError("Error fetching patient ID... Please try again, could be a connection issue.");
//     };
//     xhr.send('name=' + encodeURIComponent(email));
// }

// function showError(message) {
//     var errorMessageElement = document.getElementById('errorMessage');
//     errorMessageElement.textContent = message;
//     var errorContainer = document.getElementById('errorContainer');
//     errorContainer.style.display = 'block';
// }

// function hideError() {
//     var errorContainer = document.getElementById('errorContainer');
//     errorContainer.style.display = 'none';
// }

// function displayId(patientId) {
//     var idInput = document.getElementById('id');
//     idInput.value = patientId;
// }