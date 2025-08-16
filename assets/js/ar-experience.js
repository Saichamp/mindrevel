/*
==================================================
dev3 solutions - AR.js Integration
==================================================
Author: dev3 solutions
Version: 1.0
License: MIT License
==================================================
*/

// Wait for DOM to load before initializing AR experience
document.addEventListener('DOMContentLoaded', function() {
    // Check if AR container exists
    const arContainer = document.getElementById('ar-experience');
    if (arContainer) {
        initARExperience();
    }
    
    // Check if AR button exists
    const arButton = document.getElementById('ar-button');
    if (arButton) {
        arButton.addEventListener('click', launchARExperience);
    }
});

// Initialize AR Experience
function initARExperience() {
    // This function prepares the AR scene but doesn't start it yet
    console.log('AR experience initialized and ready to launch');
    
    // Add AR instructions
    const arContainer = document.getElementById('ar-experience');
    
    // Create AR instructions element if it doesn't exist
    if (!document.getElementById('ar-instructions')) {
        const instructions = document.createElement('div');
        instructions.id = 'ar-instructions';
        instructions.className = 'ar-instructions';
        instructions.innerHTML = `
            <div class="ar-instructions-content">
                <h3>AR Experience Instructions</h3>
                <p>Point your camera at a flat surface to place the 3D model.</p>
                <ul>
                    <li>Pinch to resize the model</li>
                    <li>Use two fingers to rotate</li>
                    <li>Tap on the model to interact</li>
                </ul>
                <button id="ar-close-instructions" class="btn btn-primary rounded-pill">Got it!</button>
            </div>
        `;
        arContainer.appendChild(instructions);
        
        // Add event listener to close instructions
        document.getElementById('ar-close-instructions').addEventListener('click', function() {
            document.getElementById('ar-instructions').style.display = 'none';
        });
    }
}

// Launch AR Experience
function launchARExperience() {
    // Check if AR is available in the browser
    if (!navigator.xr || !navigator.xr.isSessionSupported) {
        showARNotSupportedMessage();
        return;
    }
    
    // Try to start AR session
    navigator.xr.isSessionSupported('immersive-ar').then((supported) => {
        if (supported) {
            startARSession();
        } else {
            showARNotSupportedMessage();
        }
    }).catch((error) => {
        console.error('Error checking AR support:', error);
        showARNotSupportedMessage();
    });
}

// Start AR Session
function startARSession() {
    // Show loading indicator
    showARLoadingIndicator();
    
    // Set up AR.js scene
    const arScene = document.createElement('a-scene');
    arScene.setAttribute('embedded', '');
    arScene.setAttribute('arjs', 'trackingMethod: best; sourceType: webcam; debugUIEnabled: false;');
    
    // Create camera entity
    const camera = document.createElement('a-entity');
    camera.setAttribute('camera', '');
    camera.setAttribute('look-controls', '');
    arScene.appendChild(camera);
    
    // Create marker entity
    const marker = document.createElement('a-marker');
    marker.setAttribute('preset', 'hiro');
    marker.setAttribute('raycaster', 'objects: .clickable');
    marker.setAttribute('emitevents', 'true');
    marker.setAttribute('cursor', 'fuse: false; rayOrigin: mouse;');
    arScene.appendChild(marker);
    
    // Add 3D model to marker
    const model = document.createElement('a-entity');
    model.setAttribute('class', 'clickable');
    model.setAttribute('position', '0 0 0');
    model.setAttribute('rotation', '0 0 0');
    model.setAttribute('scale', '0.05 0.05 0.05');
    model.setAttribute('gltf-model', 'https://cdn.jsdelivr.net/gh/KhronosGroup/glTF-Sample-Models@master/2.0/Duck/glTF/Duck.gltf');
    model.setAttribute('animation-mixer', '');
    marker.appendChild(model);
    
    // Add logo model
    const logo = document.createElement('a-entity');
    logo.setAttribute('class', 'clickable');
    logo.setAttribute('position', '0 1 0');
    logo.setAttribute('rotation', '0 0 0');
    logo.setAttribute('scale', '1 1 1');
    logo.setAttribute('text', 'value: dev3 solutions; color: #5e35b1; align: center; width: 5;');
    marker.appendChild(logo);
    
    // Add event listener for model click
    model.addEventListener('click', function() {
        // Toggle animation or interaction
        const currentScale = model.getAttribute('scale');
        const newScale = {
            x: currentScale.x * 1.2,
            y: currentScale.y * 1.2,
            z: currentScale.z * 1.2
        };
        
        model.setAttribute('animation', {
            property: 'scale',
            to: `${newScale.x} ${newScale.y} ${newScale.z}`,
            dur: 300,
            easing: 'easeOutQuad'
        });
        
        // Reset after a short delay
        setTimeout(() => {
            model.setAttribute('animation', {
                property: 'scale',
                to: `${currentScale.x} ${currentScale.y} ${currentScale.z}`,
                dur: 300,
                easing: 'easeInQuad'
            });
        }, 500);
    });
    
    // Add lights to the scene
    const ambientLight = document.createElement('a-entity');
    ambientLight.setAttribute('light', 'type: ambient; color: #ffffff; intensity: 0.5;');
    arScene.appendChild(ambientLight);
    
    const directionalLight = document.createElement('a-entity');
    directionalLight.setAttribute('light', 'type: directional; color: #ffffff; intensity: 1;');
    directionalLight.setAttribute('position', '0 1 1');
    arScene.appendChild(directionalLight);
    
    // Add AR scene to container
    const arContainer = document.getElementById('ar-experience');
    arContainer.innerHTML = '';
    arContainer.appendChild(arScene);
    
    // Add a close button
    const closeButton = document.createElement('button');
    closeButton.className = 'ar-close-button';
    closeButton.innerHTML = '<i class="fas fa-times"></i>';
    closeButton.addEventListener('click', endARSession);
    arContainer.appendChild(closeButton);
    
    // Show AR container
    arContainer.style.display = 'block';
    
    // Hide loading indicator after a short delay
    setTimeout(hideARLoadingIndicator, 2000);
}

// End AR Session
function endARSession() {
    const arContainer = document.getElementById('ar-experience');
    arContainer.style.display = 'none';
    arContainer.innerHTML = '';
    
    // Re-initialize AR experience for next use
    initARExperience();
}

// Show AR Not Supported Message
function showARNotSupportedMessage() {
    const arContainer = document.getElementById('ar-experience');
    arContainer.style.display = 'flex';
    
    // Create message element
    const message = document.createElement('div');
    message.className = 'ar-not-supported';
    message.innerHTML = `
        <div class="ar-message-content">
            <h3>AR Not Supported</h3>
            <p>Your device or browser doesn't support Augmented Reality.</p>
            <p>Try using a more recent mobile device with a compatible browser (Chrome, Safari, Firefox).</p>
            <button id="ar-close-message" class="btn btn-primary rounded-pill">Close</button>
        </div>
    `;
    arContainer.innerHTML = '';
    arContainer.appendChild(message);
    
    // Add event listener to close message
    document.getElementById('ar-close-message').addEventListener('click', function() {
        arContainer.style.display = 'none';
    });
}

// Show AR Loading Indicator
function showARLoadingIndicator() {
    const arContainer = document.getElementById('ar-experience');
    
    // Create loading indicator if it doesn't exist
    if (!document.getElementById('ar-loading')) {
        const loading = document.createElement('div');
        loading.id = 'ar-loading';
        loading.className = 'ar-loading';
        loading.innerHTML = `
            <div class="ar-loading-spinner"></div>
            <p>Initializing AR Experience...</p>
        `;
        arContainer.appendChild(loading);
    } else {
        document.getElementById('ar-loading').style.display = 'flex';
    }
}

// Hide AR Loading Indicator
function hideARLoadingIndicator() {
    const loadingElement = document.getElementById('ar-loading');
    if (loadingElement) {
        loadingElement.style.display = 'none';
    }
}

// AR Marker Detection Helper
function setupARMarkerDetection() {
    // This function sets up detection for custom markers
    document.addEventListener('arjs-nft-loaded', function(ev) {
        console.log('AR.js NFT marker loaded');
    });
    
    document.addEventListener('markerFound', function(ev) {
        console.log('Marker found:', ev);
    });
    
    document.addEventListener('markerLost', function(ev) {
        console.log('Marker lost:', ev);
    });
}

// AR Product Visualization
// This function would be used for specific AR product showcases
function setupARProductVisualization(productId) {
    // Load specific product model based on ID
    const productModels = {
        'web-dev': 'https://example.com/models/web-dev-model.gltf',
        'mobile-app': 'https://example.com/models/mobile-app-model.gltf',
        'digital-marketing': 'https://example.com/models/marketing-model.gltf'
    };
    
    // Get model URL
    const modelUrl = productModels[productId] || 'https://cdn.jsdelivr.net/gh/KhronosGroup/glTF-Sample-Models@master/2.0/Duck/glTF/Duck.gltf';
    
    // Update model in AR scene
    const arScene = document.querySelector('a-scene');
    if (arScene) {
        const model = arScene.querySelector('.clickable');
        if (model) {
            model.setAttribute('gltf-model', modelUrl);
            
            // Add product-specific animations or interactions
            if (productId === 'web-dev') {
                model.setAttribute('animation', 'property: rotation; to: 0 360 0; loop: true; dur: 10000; easing: linear');
            } else if (productId === 'mobile-app') {
                model.setAttribute('animation', 'property: position; to: 0 0.5 0; loop: true; dir: alternate; dur: 2000; easing: easeInOutQuad');
            } else if (productId === 'digital-marketing') {
                model.setAttribute('animation', 'property: scale; to: 0.06 0.06 0.06; loop: true; dir: alternate; dur: 2000; easing: easeInOutQuad');
            }
        }
    }
}

// AR Business Card
// This function would display an interactive AR business card
function setupARBusinessCard() {
    const arScene = document.querySelector('a-scene');
    if (!arScene) return;
    
    const marker = arScene.querySelector('a-marker');
    if (!marker) return;
    
    // Clear existing content
    marker.innerHTML = '';
    
    // Create business card base
    const cardBase = document.createElement('a-box');
    cardBase.setAttribute('width', '3');
    cardBase.setAttribute('height', '0.1');
    cardBase.setAttribute('depth', '2');
    cardBase.setAttribute('position', '0 0.05 0');
    cardBase.setAttribute('color', '#ffffff');
    marker.appendChild(cardBase);
    
    // Add company logo
    const logo = document.createElement('a-entity');
    logo.setAttribute('position', '-1 0.1 0.7');
    logo.setAttribute('scale', '0.5 0.5 0.5');
    logo.setAttribute('text', 'value: dev3 solutions; color: #5e35b1; align: center; width: 5;');
    marker.appendChild(logo);
    
    // Add job title
    const jobTitle = document.createElement('a-entity');
    jobTitle.setAttribute('position', '-1 0.1 0.3');
    jobTitle.setAttribute('scale', '0.3 0.3 0.3');
    jobTitle.setAttribute('text', 'value: Digital Solutions Company; color: #2196f3; align: center; width: 7;');
    marker.appendChild(jobTitle);
    
    // Add contact info
    const contact = document.createElement('a-entity');
    contact.setAttribute('position', '1 0.1 0.5');
    contact.setAttribute('scale', '0.25 0.25 0.25');
    contact.setAttribute('text', 'value: Email: contact@dev3solutions.com\nPhone: +91 6304201101; color: #333333; align: left; width: 10;');
    marker.appendChild(contact);
    
    // Add website
    const website = document.createElement('a-entity');
    website.setAttribute('position', '0 0.1 -0.5');
    website.setAttribute('scale', '0.3 0.3 0.3');
    website.setAttribute('text', 'value: www.dev3solutions.com; color: #5e35b1; align: center; width: 8;');
    marker.appendChild(website);
    
    // Add interactive elements
    const emailButton = document.createElement('a-entity');
    emailButton.setAttribute('class', 'clickable');
    emailButton.setAttribute('geometry', 'primitive: plane; width: 1; height: 0.3;');
    emailButton.setAttribute('material', 'color: #5e35b1; opacity: 0.8;');
    emailButton.setAttribute('position', '1 0.1 0');
    emailButton.setAttribute('text', 'value: Contact Us; color: white; align: center; width: 3;');
    marker.appendChild(emailButton);
    
    // Add click event to email button
    emailButton.addEventListener('click', function() {
        window.open('mailto:contact@dev3solutions.com', '_blank');
    });
    
    console.log('AR Business Card initialized');
}

// Initialize AR elements when document is loaded
document.addEventListener('DOMContentLoaded', setupARMarkerDetection);