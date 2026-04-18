
function toggleMenu() {
    const menuContainer = document.querySelector('.menu-container');
    menuContainer.classList.toggle('active');
}
// function Edit(){
//     //display the edit form
//     document.getElementById('editFormContainer').style.display = 'block';
//     //get the display to be edited
//      var editable = document.getElementById('amount').textContent.trim();
//      var editable1 = document.getElementById('is_paid');
//      document.getElementById('content').value = editable && editable1;
// }
// function Edited(){
//     //get the edited content
//     var edited = document.getElementById('content').value;
//     var nums  = document.getElementById('num').value;
//     if (edited.trim() === ''){
//         alert('Input cannot be empty');
//         return false;
//     }

//     //ajax to update db
//     var xhr = new XMLHttpRequest();
//     xhr.open('POST', 'make.php', true);
//     xhr.setRequestHeader('Content-type','application/x-www-form-urlencoded');
//     xhr.onload = function(){
//         if (xhr.status === 200){
//             //updated the diplayed content on success
//             document.getElementById('content').textContent = edited;
//             //hide edit form 
//             document.getElementById('editFormContainer').style.display = 'none';
//         } else{
//             alert('Error updating content. Please try again.');
//         }
//     };
//     xhr.onerror = function(){
//         alert('Error updating.....try again!');
//     };
//     xhr.send('edited='+ encodeURIComponent(edited)+'&nums=' + encodeURIComponent(nums));
//     return false;
// }
document.addEventListener('DOMContentLoaded',function(){
    const showPopupBtn  =  document.getElementById('showPopupBtn');
    const popupOverlay  =  document.getElementById('popupOverlay');
    const closePopupBtn  = popupOverlay ? popupOverlay.querySelector('.popup .close') : null;
    
    function showPopup(){
        popupOverlay.style.display = 'flex';
    }
    function closePopup(){
        popupOverlay.style.display = 'none';
    }
    //event listener for the button to show the popup
    if(showPopupBtn) showPopupBtn.addEventListener('click', showPopup);
    //event listener for the button to close the popup
    if(closePopupBtn) closePopupBtn.addEventListener('click', closePopup);
    //optionally clicking out of the popup
        window.addEventListener('click',function(event){
            if (popupOverlay && event.target === popupOverlay){
                closePopup();
            }
        });


});




