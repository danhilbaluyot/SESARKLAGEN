const signUpButton = document.getElementById('signUpButton');
const signInButton = document.getElementById('signInButton');
const recoverPasswordLink = document.getElementById('recoverPasswordLink');
const backToSignInButton = document.getElementById('backToSignIn');

const signInForm = document.getElementById('signIn');
const signUpForm = document.getElementById('signUp');
const forgotPasswordForm = document.getElementById('forgotPassword');

// Show Sign Up
signUpButton.addEventListener('click', function () {
  signInForm.style.display = "none";
  signUpForm.style.display = "block";
  forgotPasswordForm.style.display = "none";
});

// Show Sign In
signInButton.addEventListener('click', function () {
  signInForm.style.display = "block";
  signUpForm.style.display = "none";
  forgotPasswordForm.style.display = "none";
});

// Show Forgot Password
recoverPasswordLink.addEventListener('click', function (e) {
  e.preventDefault();
  signInForm.style.display = "none";
  signUpForm.style.display = "none";
  forgotPasswordForm.style.display = "block";
});

// Back to Sign In from Forgot Password
backToSignInButton.addEventListener('click', function () {
  forgotPasswordForm.style.display = "none";
  signInForm.style.display = "block";
});
