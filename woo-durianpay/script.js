(function() {
    var data = durianpay_wc_checkout_vars;
    var openTimeout;
    var checkout;

    function showCheckoutError() {
      clearTimeout(openTimeout);
      document.getElementById('msg-durianpay-open-failed').hidden = false;
    }

    data.onSuccess = function(response) {
      clearTimeout(openTimeout);
      document.getElementById('durianpay_payment_id').value = response.payment_id;
      document.getElementById('durianpay_payment_success').value = response.success;
      document.durianpayform.submit();
    }

    data.onFailure = showCheckoutError;

    data.onClose = function(response) {
        clearTimeout(openTimeout);
        setDisabled('dpay-checkout-btn', false);
        
        document.getElementById('durianpay_payment_success').value = response.success;
        if(response.success && response.success === true) {
            document.getElementById('durianpay_payment_id').value = response.payment_id;
        }
        
        if(response.payment_id && response.payment_id != ""){
            document.durianpayform.submit();
        }
    }
    
    var setDisabled = function(id, state) {
        if (typeof state === 'undefined') {
          state = true;
        }

        var elem = document.getElementById(id);
        if (state === false) {
          elem.removeAttribute('disabled');
        } else {
          elem.setAttribute('disabled', state);
        }
    };


    // global method
    function openCheckout() {
        setDisabled('dpay-checkout-btn');
        document.getElementById('msg-durianpay-open-failed').hidden = true;
        try {
            checkout = checkout || Durianpay.init(data);
            // The SDK opens asynchronously without returning a promise.
            openTimeout = setTimeout(function () {
                if (!document.querySelector('iframe[id^="dpay-checkout-modal-iframe-"]')) {
                    showCheckoutError();
                }
            }, 15000);
            checkout.checkout();
        } catch (error) {
            showCheckoutError();
        }
    }

    function addEvent(element, evnt, funct) {
    if (element.attachEvent) {
        return element.attachEvent('on' + evnt, funct);
    } else return element.addEventListener(evnt, funct, false);
    }

    function startCheckout() {
        addEvent(document.getElementById('dpay-checkout-btn'), 'click', openCheckout);
        addEvent(document.getElementById('dpay-checkout-reload'), 'click', function () {
            window.location.reload();
        });
        openCheckout();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', startCheckout);
    } else {
        startCheckout();
    }
  })();