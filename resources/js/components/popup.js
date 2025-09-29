const Popup = () => {
  const trigger           = document.getElementsByClassName('JS__popup'),
        triggerClose      = document.getElementsByClassName('JS__popup-close'),
        container         = document.querySelectorAll('.popup'),
        containerOverlay  = document.querySelectorAll('.popup__overlay');

  
  if(trigger) {
    for (let i = 0; i < trigger.length; i++) {
      const element       = trigger[i];

            // console.log(elementClose);
      element.addEventListener('click', function(e) {
        const type = this.getAttribute('data-popup');
        console.log(type, i);

        const elementPopup = document.querySelector('.popup__'+type);
        
        elementPopup.classList.add('show');
        containerOverlay[0].classList.add('show');
      });

    }
  }
  
  if(triggerClose) {
    for (let i = 0; i < triggerClose.length; i++) {
      const element       = triggerClose[i];

      element.addEventListener('click', function(e) {
        console.log('halo close');

        Array.from(container).forEach(
          (el) => el.classList.remove('show')
        );
        Array.from(containerOverlay).forEach(
          (el) => el.classList.remove('show')
        );

      });
    }


  }
}

export default Popup;