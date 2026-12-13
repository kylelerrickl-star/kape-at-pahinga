const usernameInput = document.getElementById('username');
const passwordInput = document.getElementById('password');
const signinBtn = document.getElementById('signinBtn');
const pinkBear = document.getElementById('pinkBear');
const bearPaws = document.getElementById('bearPaws');
const btnArea = document.getElementById('btnArea');
const hintText = document.getElementById('hintText');
const loginForm = document.getElementById('loginForm');

function isFormValid() {
    return usernameInput.value.trim() !== '' && passwordInput.value.trim() !== '';
}

function updateBearState() {
    if (isFormValid()) {
        // Bibitawan na ng pink bear ang Sign In button
        pinkBear.classList.add('released');
        bearPaws.classList.add('released');
        signinBtn.classList.remove('locked');
        hintText.classList.remove('show');
    } else {
        // Kakapit ulit ang pink bear kapag binura ang laman
        pinkBear.classList.remove('released');
        bearPaws.classList.remove('released');
        signinBtn.classList.add('locked');
    }
}

// Kapag pinindot ang Sign In habang hawak pa ng bear
signinBtn.addEventListener('click', (e) => {
    if (!isFormValid()) {
        e.preventDefault();
        hintText.classList.add('show');
        
        // Uuga ang bear at button para ipakita na ayaw bitawan
        btnArea.classList.remove('shake');
        void btnArea.offsetWidth; // Reset animation
        btnArea.classList.add('shake');
    }
});

loginForm.addEventListener('submit', (e) => {
    if (!isFormValid()) {
        e.preventDefault();
        hintText.classList.add('show');
    }
});

usernameInput.addEventListener('input', updateBearState);
passwordInput.addEventListener('input', updateBearState);

// Initial check pag-load ng page (hal. kung may remembered username)
updateBearState();
