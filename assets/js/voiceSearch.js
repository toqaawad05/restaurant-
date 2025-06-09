document.addEventListener("DOMContentLoaded", () => {
    // Voice search elements
    const voiceSearchIcon = document.getElementById('voiceSearchIcon');
    const voiceSearchContainer = document.getElementById('voiceSearchContainer');
    const closeVoiceSearch = document.getElementById('closeVoiceSearch');
    const voiceSearchResult = document.getElementById('voiceSearchResult');
    const navLinks = document.querySelector('.nav-links');
    
    // Speech recognition variables
    let recognition;
    let isListening = false;
    let voiceTimeout;
    let audioContext;
    let analyser;
    let microphone;
    let animationFrameId;
    let lastTranscriptTime = 0;
    let speechTooFastWarningShown = false;
    
    // Check browser support for speech recognition
    function checkVoiceRecognitionSupport() {
        return 'webkitSpeechRecognition' in window || 
               'SpeechRecognition' in window;
    }
    
    // Initialize audio analyzer for volume detection
    async function initAudioAnalyzer() {
        try {
            // Create audio context
            audioContext = new (window.AudioContext || window.webkitAudioContext)();
            analyser = audioContext.createAnalyser();
            
            // Configure analyser
            analyser.fftSize = 256;
            analyser.smoothingTimeConstant = 0.8;
            
            // Get microphone access
            const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
            microphone = audioContext.createMediaStreamSource(stream);
            microphone.connect(analyser);
            
            // Start analyzing volume
            analyzeVolume();
        } catch (error) {
            console.error('Error initializing audio analyzer:', error);
        }
    }
    
    // Analyze volume and update wave animation
    function analyzeVolume() {
        if (!analyser) return;
        
        const dataArray = new Uint8Array(analyser.frequencyBinCount);
        const voiceWave = document.querySelector('.voice-wave');
        
        function updateAnimation() {
            if (!isListening) {
                cancelAnimationFrame(animationFrameId);
                return;
            }
            
            // Get volume data
            analyser.getByteFrequencyData(dataArray);
            
            // Calculate average volume (0-255)
            let sum = 0;
            for (let i = 0; i < dataArray.length; i++) {
                sum += dataArray[i];
            }
            const average = sum / dataArray.length;
            
            // Map volume to scale (1-3)
            const scale = 1 + (average / 255) * 2;
            
            // Apply scale to voice wave
            if (voiceWave) {
                voiceWave.style.transform = `scale(${scale})`;
                
                // Change color intensity based on volume
                const colorIntensity = Math.min(255, Math.floor(average * 1.5));
                voiceWave.style.backgroundColor = `rgb(${colorIntensity}, 0, ${255 - colorIntensity})`;
            }
            
            // Continue animation loop
            animationFrameId = requestAnimationFrame(updateAnimation);
        }
        
        // Start animation loop
        animationFrameId = requestAnimationFrame(updateAnimation);
    }
    
    // Initialize speech recognition
    function initSpeechRecognition() {
        const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
        recognition = new SpeechRecognition();
        recognition.lang = 'en-US';
        recognition.continuous = false;
        recognition.interimResults = true;
        
        // When speech recognition starts
        recognition.onstart = () => {
            isListening = true;
            voiceSearchContainer.classList.add('listening');
            voiceSearchResult.textContent = '';
            speechTooFastWarningShown = false;
            
            // Initialize audio analyzer for volume visualization
            initAudioAnalyzer();
        };
        
        // When results are received
        recognition.onresult = (event) => {
            const currentTime = new Date().getTime();
            const transcript = Array.from(event.results)
                .map(result => result[0].transcript)
                .join('');
            
            // Check if speech is too fast (less than 300ms between results)
            if (lastTranscriptTime > 0 && currentTime - lastTranscriptTime < 300 && !speechTooFastWarningShown) {
                voiceSearchResult.innerHTML = '<span style="color: #ff6b6b;">Please slow down and wait...</span><br>' + transcript;
                speechTooFastWarningShown = true;
            } else {
                voiceSearchResult.textContent = transcript;
            }
            
            lastTranscriptTime = currentTime;
            
            // Reset timeout
            clearTimeout(voiceTimeout);
            
            // If user stops speaking, wait 2 seconds then search
            voiceTimeout = setTimeout(() => {
                if (transcript.trim() !== '') {
                    stopListening();
                    searchWithVoice(transcript);
                }
            }, 2000);
        };
        
        // When speech recognition ends
        recognition.onend = () => {
            isListening = false;
            voiceSearchContainer.classList.remove('listening');
            
            // Stop audio analysis
            if (animationFrameId) {
                cancelAnimationFrame(animationFrameId);
            }
            
            // Close audio tracks
            if (microphone && microphone.mediaStream) {
                microphone.mediaStream.getTracks().forEach(track => track.stop());
            }
        };
        
        // When an error occurs
        recognition.onerror = (event) => {
            console.error('Speech recognition error:', event.error);
            isListening = false;
            voiceSearchContainer.classList.remove('listening');
            
            if (event.error === 'no-speech') {
                voiceSearchResult.textContent = 'No speech detected. Please try again.';
            } else {
                voiceSearchResult.textContent = 'Speech recognition error. Please try again.';
            }
            
            // Hide message after 3 seconds
            setTimeout(() => {
                hideVoiceSearch();
            }, 3000);
        };
    }
    
    // Start listening
    function startListening() {
        if (!checkVoiceRecognitionSupport()) {
            alert('Your browser does not support speech recognition.');
            return;
        }
        
        if (!recognition) {
            initSpeechRecognition();
        }
        
        try {
            recognition.start();
            showVoiceSearch();
        } catch (error) {
            console.error('Error starting speech recognition:', error);
        }
    }
    
    // Stop listening
    function stopListening() {
        if (recognition && isListening) {
            recognition.stop();
        }
    }
    
    // Search with voice
    function searchWithVoice(query) {
        if (query.trim() === '') return;
        
        // Redirect to search page
        window.location.href = `search.php?query=${encodeURIComponent(query)}`;
    }
    
    // Show voice search interface
    function showVoiceSearch() {
        if (navLinks) navLinks.style.display = 'none';
        voiceSearchContainer.style.display = 'flex';
    }
    
    // Hide voice search interface
    function hideVoiceSearch() {
        voiceSearchContainer.style.display = 'none';
        if (navLinks) navLinks.style.display = 'flex';
        stopListening();
    }
    
    // Add event listeners
    if (voiceSearchIcon) {
        voiceSearchIcon.addEventListener('click', () => {
            startListening();
        });
    }
    
    if (closeVoiceSearch) {
        closeVoiceSearch.addEventListener('click', () => {
            hideVoiceSearch();
        });
    }
    
    // Close voice search when pressing Escape
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && voiceSearchContainer.style.display === 'flex') {
            hideVoiceSearch();
        }
    });
});