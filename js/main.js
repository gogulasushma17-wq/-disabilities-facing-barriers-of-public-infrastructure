// assets/js/main.js
document.addEventListener('DOMContentLoaded', function() {
    
    // Font size controls
    const increaseFont = document.getElementById('increase-font');
    const decreaseFont = document.getElementById('decrease-font');
    
    if(increaseFont) {
        increaseFont.addEventListener('click', function() {
            document.body.classList.add('large-font');
            localStorage.setItem('fontSize', 'large');
        });
    }
    
    if(decreaseFont) {
        decreaseFont.addEventListener('click', function() {
            document.body.classList.remove('large-font');
            localStorage.setItem('fontSize', 'normal');
        });
    }
    
    // High contrast mode
    const highContrast = document.getElementById('high-contrast');
    if(highContrast) {
        highContrast.addEventListener('click', function() {
            document.body.classList.toggle('high-contrast');
            const isHighContrast = document.body.classList.contains('high-contrast');
            localStorage.setItem('highContrast', isHighContrast);
        });
    }
    
    // Load saved preferences
    if(localStorage.getItem('fontSize') === 'large') {
        document.body.classList.add('large-font');
    }
    
    if(localStorage.getItem('highContrast') === 'true') {
        document.body.classList.add('high-contrast');
    }
    
    // Screen reader mode
    const screenReaderBtn = document.getElementById('screen-reader-mode');
    if(screenReaderBtn) {
        screenReaderBtn.addEventListener('click', function() {
            alert('Screen reader mode: Make sure your screen reader software is enabled. This website is optimized for NVDA, JAWS, and VoiceOver.');
        });
    }
    
    // Voice input (simplified)
    const voiceInputBtn = document.getElementById('voice-input');
    if(voiceInputBtn && 'webkitSpeechRecognition' in window) {
        const recognition = new webkitSpeechRecognition();
        recognition.continuous = false;
        recognition.lang = 'en-US';
        
        voiceInputBtn.addEventListener('click', function() {
            recognition.start();
        });
        
        recognition.onresult = function(event) {
            const description = document.getElementById('description');
            if(description) {
                description.value = event.results[0][0].transcript;
            }
        };
    } else if(voiceInputBtn) {
        voiceInputBtn.disabled = true;
        voiceInputBtn.title = 'Voice input not supported in this browser';
    }
    
    // Form validation
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if(!field.value.trim()) {
                    isValid = false;
                    field.style.borderColor = 'red';
                } else {
                    field.style.borderColor = '#ddd';
                }
            });
            
            if(!isValid) {
                e.preventDefault();
                alert('Please fill in all required fields.');
            }
        });
    });
});