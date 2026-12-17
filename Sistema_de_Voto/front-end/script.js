const wrapperStudent = document.querySelector('.wrapperStudent');
const loginLink = document.querySelector('.login-link');
const registoLink = document.querySelector('.registo-link');
const btnPopupStudent = document.querySelector('.btnloginStudent-popup');
const iconCloseStudent = document.querySelector('.icon-close');

registoLink.addEventListener('click', ()=> {
    wrapperStudent.classList.add('active');
});

loginLink.addEventListener('click', ()=> {
    wrapperStudent.classList.remove('active');
});

btnPopupStudent.addEventListener('click', ()=> {
    wrapperStudent.classList.add('active-popup');
});

iconCloseStudent.addEventListener('click', ()=> {
    wrapperStudent.classList.remove('active-popup');
});