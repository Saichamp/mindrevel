/*
==================================================
dev3 solutions - Three.js Integration
==================================================
Author: dev3 solutions
Version: 1.0
License: MIT License
==================================================
*/

// Wait for DOM to load before initializing Three.js scenes
document.addEventListener('DOMContentLoaded', function() {
    // Check if hero section contains a Three.js container
    const heroThreeContainer = document.getElementById('hero-three-js');
    if (heroThreeContainer) {
        initHeroScene(heroThreeContainer);
    }
    
    // Check if about section contains a Three.js container
    const aboutThreeContainer = document.getElementById('about-three-js');
    if (aboutThreeContainer) {
        initAboutScene(aboutThreeContainer);
    }
    
    // Check if services section contains a Three.js container
    const servicesThreeContainer = document.getElementById('services-three-js');
    if (servicesThreeContainer) {
        initServicesScene(servicesThreeContainer);
    }
});

// Hero Section 3D Scene - Digital Network Visualization
function initHeroScene(container) {
    // Create scene, camera, and renderer
    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(75, container.clientWidth / container.clientHeight, 0.1, 1000);
    
    const renderer = new THREE.WebGLRenderer({
        antialias: true,
        alpha: true // Transparent background
    });
    
    renderer.setSize(container.clientWidth, container.clientHeight);
    renderer.setPixelRatio(window.devicePixelRatio);
    container.appendChild(renderer.domElement);
    
    // Create lights
    const ambientLight = new THREE.AmbientLight(0x404040, 1);
    scene.add(ambientLight);
    
    const directionalLight = new THREE.DirectionalLight(0xffffff, 0.8);
    directionalLight.position.set(1, 1, 1);
    scene.add(directionalLight);
    
    // Create particles geometry
    const particlesGeometry = new THREE.BufferGeometry();
    const particleCount = 500;
    
    const positions = new Float32Array(particleCount * 3);
    const colors = new Float32Array(particleCount * 3);
    
    // Use primary and secondary colors from the website theme
    const color1 = new THREE.Color(0x5e35b1); // Primary
    const color2 = new THREE.Color(0x2196f3); // Secondary
    
    for (let i = 0; i < particleCount; i++) {
        // Position
        const x = (Math.random() - 0.5) * 10;
        const y = (Math.random() - 0.5) * 10;
        const z = (Math.random() - 0.5) * 10;
        
        positions[i * 3] = x;
        positions[i * 3 + 1] = y;
        positions[i * 3 + 2] = z;
        
        // Color - lerp between primary and secondary colors
        const lerpFactor = Math.random();
        const particleColor = new THREE.Color().lerpColors(color1, color2, lerpFactor);
        
        colors[i * 3] = particleColor.r;
        colors[i * 3 + 1] = particleColor.g;
        colors[i * 3 + 2] = particleColor.b;
    }
    
    particlesGeometry.setAttribute('position', new THREE.BufferAttribute(positions, 3));
    particlesGeometry.setAttribute('color', new THREE.BufferAttribute(colors, 3));
    
    // Create connections between close particles
    const linePositions = [];
    const lineColors = [];
    const lineMaterial = new THREE.LineBasicMaterial({ 
        vertexColors: true,
        transparent: true,
        opacity: 0.4
    });
    
    const maxDistance = 2; // Maximum distance for creating connections
    
    for (let i = 0; i < particleCount; i++) {
        const x1 = positions[i * 3];
        const y1 = positions[i * 3 + 1];
        const z1 = positions[i * 3 + 2];
        
        for (let j = i + 1; j < particleCount; j++) {
            const x2 = positions[j * 3];
            const y2 = positions[j * 3 + 1];
            const z2 = positions[j * 3 + 2];
            
            // Calculate distance between particles
            const distance = Math.sqrt(
                Math.pow(x2 - x1, 2) + 
                Math.pow(y2 - y1, 2) + 
                Math.pow(z2 - z1, 2)
            );
            
            // Create connection if particles are close enough
            if (distance < maxDistance) {
                linePositions.push(x1, y1, z1);
                linePositions.push(x2, y2, z2);
                
                // Get colors of both particles
                const r1 = colors[i * 3];
                const g1 = colors[i * 3 + 1];
                const b1 = colors[i * 3 + 2];
                
                const r2 = colors[j * 3];
                const g2 = colors[j * 3 + 1];
                const b2 = colors[j * 3 + 2];
                
                // Use average color for lines
                lineColors.push(r1, g1, b1);
                lineColors.push(r2, g2, b2);
            }
        }
    }
    
    // Create line geometry
    const lineGeometry = new THREE.BufferGeometry();
    lineGeometry.setAttribute('position', new THREE.Float32BufferAttribute(linePositions, 3));
    lineGeometry.setAttribute('color', new THREE.Float32BufferAttribute(lineColors, 3));
    
    const lines = new THREE.LineSegments(lineGeometry, lineMaterial);
    scene.add(lines);
    
    // Create particle material
    const particleMaterial = new THREE.PointsMaterial({
        size: 0.05,
        vertexColors: true,
        transparent: true,
        opacity: 0.8
    });
    
    // Create particle system
    const particleSystem = new THREE.Points(particlesGeometry, particleMaterial);
    scene.add(particleSystem);
    
    // Position camera
    camera.position.z = 5;
    
    // Variables for animation
    let mouseX = 0;
    let mouseY = 0;
    let targetX = 0;
    let targetY = 0;
    
    // Track mouse movement
    document.addEventListener('mousemove', (event) => {
        mouseX = (event.clientX / window.innerWidth) * 2 - 1;
        mouseY = -(event.clientY / window.innerHeight) * 2 + 1;
    });
    
    // Handle window resize
    window.addEventListener('resize', () => {
        camera.aspect = container.clientWidth / container.clientHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(container.clientWidth, container.clientHeight);
    });
    
    // Animation loop
    function animate() {
        requestAnimationFrame(animate);
        
        // Smooth mouse movement
        targetX = mouseX * 0.2;
        targetY = mouseY * 0.2;
        
        // Rotate based on mouse position
        particleSystem.rotation.y += 0.001;
        particleSystem.rotation.x += 0.0005;
        
        lines.rotation.y += 0.001;
        lines.rotation.x += 0.0005;
        
        // Apply mouse movement effect
        particleSystem.rotation.y += (targetX - particleSystem.rotation.y) * 0.05;
        particleSystem.rotation.x += (targetY - particleSystem.rotation.x) * 0.05;
        
        lines.rotation.y += (targetX - lines.rotation.y) * 0.05;
        lines.rotation.x += (targetY - lines.rotation.x) * 0.05;
        
        renderer.render(scene, camera);
    }
    
    animate();
}

// About Section 3D Scene - Floating Geometric Shapes
function initAboutScene(container) {
    // Create scene, camera, and renderer
    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(60, container.clientWidth / container.clientHeight, 0.1, 1000);
    
    const renderer = new THREE.WebGLRenderer({
        antialias: true,
        alpha: true
    });
    
    renderer.setSize(container.clientWidth, container.clientHeight);
    renderer.setPixelRatio(window.devicePixelRatio);
    container.appendChild(renderer.domElement);
    
    // Create lights
    const ambientLight = new THREE.AmbientLight(0x404040, 1);
    scene.add(ambientLight);
    
    const directionalLight = new THREE.DirectionalLight(0xffffff, 1);
    directionalLight.position.set(5, 5, 5);
    scene.add(directionalLight);
    
    // Create group for all objects
    const group = new THREE.Group();
    scene.add(group);
    
    // Create materials
    const material1 = new THREE.MeshStandardMaterial({
        color: 0x5e35b1, // Primary color
        metalness: 0.2,
        roughness: 0.5
    });
    
    const material2 = new THREE.MeshStandardMaterial({
        color: 0x2196f3, // Secondary color
        metalness: 0.2,
        roughness: 0.5
    });
    
    const wireframeMaterial = new THREE.MeshStandardMaterial({
        color: 0xffffff,
        wireframe: true,
        transparent: true,
        opacity: 0.3
    });
    
    // Create various geometric shapes
    // Cube
    const cubeGeometry = new THREE.BoxGeometry(1, 1, 1);
    const cube = new THREE.Mesh(cubeGeometry, material1);
    cube.position.set(-2, 0, 0);
    group.add(cube);
    
    // Sphere
    const sphereGeometry = new THREE.SphereGeometry(0.7, 32, 32);
    const sphere = new THREE.Mesh(sphereGeometry, material2);
    sphere.position.set(2, 0, 0);
    group.add(sphere);
    
    // Torus
    const torusGeometry = new THREE.TorusGeometry(0.5, 0.2, 16, 32);
    const torus = new THREE.Mesh(torusGeometry, material1);
    torus.position.set(0, 1.5, 0);
    group.add(torus);
    
    // Octahedron
    const octahedronGeometry = new THREE.OctahedronGeometry(0.7);
    const octahedron = new THREE.Mesh(octahedronGeometry, material2);
    octahedron.position.set(0, -1.5, 0);
    group.add(octahedron);
    
    // Add wireframe versions of shapes
    const cubeWire = new THREE.Mesh(cubeGeometry, wireframeMaterial);
    cubeWire.position.copy(cube.position);
    cubeWire.scale.multiplyScalar(1.1);
    group.add(cubeWire);
    
    const sphereWire = new THREE.Mesh(sphereGeometry, wireframeMaterial);
    sphereWire.position.copy(sphere.position);
    sphereWire.scale.multiplyScalar(1.1);
    group.add(sphereWire);
    
    const torusWire = new THREE.Mesh(torusGeometry, wireframeMaterial);
    torusWire.position.copy(torus.position);
    torusWire.scale.multiplyScalar(1.1);
    group.add(torusWire);
    
    const octahedronWire = new THREE.Mesh(octahedronGeometry, wireframeMaterial);
    octahedronWire.position.copy(octahedron.position);
    octahedronWire.scale.multiplyScalar(1.1);
    group.add(octahedronWire);
    
    // Position camera
    camera.position.z = 5;
    
    // Handle window resize
    window.addEventListener('resize', () => {
        camera.aspect = container.clientWidth / container.clientHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(container.clientWidth, container.clientHeight);
    });
    
    // Check if container is in viewport
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animate();
            }
        });
    }, { threshold: 0.1 });
    
    observer.observe(container);
    
    // Animation loop
    function animate() {
        requestAnimationFrame(animate);
        
        // Rotate group
        group.rotation.y += 0.005;
        group.rotation.x += 0.0025;
        
        // Individual object animations
        cube.rotation.y += 0.01;
        cube.rotation.x += 0.01;
        
        sphere.rotation.y -= 0.01;
        
        torus.rotation.x += 0.02;
        torus.rotation.y += 0.01;
        
        octahedron.rotation.y += 0.02;
        
        // Wireframe rotations
        cubeWire.rotation.copy(cube.rotation);
        sphereWire.rotation.copy(sphere.rotation);
        torusWire.rotation.copy(torus.rotation);
        octahedronWire.rotation.copy(octahedron.rotation);
        
        renderer.render(scene, camera);
    }
}

// Services Section 3D Scene - Interactive Service Icons
function initServicesScene(container) {
    // Create scene, camera, and renderer
    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(60, container.clientWidth / container.clientHeight, 0.1, 1000);
    
    const renderer = new THREE.WebGLRenderer({
        antialias: true,
        alpha: true
    });
    
    renderer.setSize(container.clientWidth, container.clientHeight);
    renderer.setPixelRatio(window.devicePixelRatio);
    container.appendChild(renderer.domElement);
    
    // Create lights
    const ambientLight = new THREE.AmbientLight(0x404040, 1);
    scene.add(ambientLight);
    
    const directionalLight = new THREE.DirectionalLight(0xffffff, 0.8);
    directionalLight.position.set(1, 1, 1);
    scene.add(directionalLight);
    
    // Create point light
    const pointLight = new THREE.PointLight(0x5e35b1, 1, 10);
    pointLight.position.set(0, 0, 3);
    scene.add(pointLight);
    
    // Create custom shader material for glowing effect
    const glowMaterial = new THREE.ShaderMaterial({
        uniforms: {
            time: { value: 0 },
            color1: { value: new THREE.Color(0x5e35b1) },
            color2: { value: new THREE.Color(0x2196f3) }
        },
        vertexShader: `
            varying vec2 vUv;
            
            void main() {
                vUv = uv;
                gl_Position = projectionMatrix * modelViewMatrix * vec4(position, 1.0);
            }
        `,
        fragmentShader: `
            uniform float time;
            uniform vec3 color1;
            uniform vec3 color2;
            varying vec2 vUv;
            
            void main() {
                float pulse = (sin(time * 2.0) + 1.0) * 0.5;
                vec3 color = mix(color1, color2, pulse);
                float alpha = smoothstep(0.5, 0.0, length(vUv - 0.5));
                gl_FragColor = vec4(color, alpha);
            }
        `,
        transparent: true,
        side: THREE.DoubleSide
    });
    
    // Create plane geometry for service icons
    const iconGeometry = new THREE.PlaneGeometry(1, 1);
    
    // Create service icons
    const iconMaterial1 = new THREE.MeshBasicMaterial({
        color: 0xffffff,
        transparent: true,
        opacity: 0.8,
        side: THREE.DoubleSide
    });
    
    const iconMaterial2 = new THREE.MeshBasicMaterial({
        color: 0xffffff,
        transparent: true,
        opacity: 0.8,
        side: THREE.DoubleSide
    });
    
    const iconMaterial3 = new THREE.MeshBasicMaterial({
        color: 0xffffff,
        transparent: true,
        opacity: 0.8,
        side: THREE.DoubleSide
    });
    
    // Create service icon meshes
    const webIcon = new THREE.Mesh(iconGeometry, iconMaterial1);
    webIcon.position.set(-2, 0, 0);
    scene.add(webIcon);
    
    const mobileIcon = new THREE.Mesh(iconGeometry, iconMaterial2);
    mobileIcon.position.set(0, 0, 0);
    scene.add(mobileIcon);
    
    const marketingIcon = new THREE.Mesh(iconGeometry, iconMaterial3);
    marketingIcon.position.set(2, 0, 0);
    scene.add(marketingIcon);
    
    // Add glow effect to icons
    const webGlow = new THREE.Mesh(iconGeometry, glowMaterial.clone());
    webGlow.position.copy(webIcon.position);
    webGlow.scale.multiplyScalar(1.5);
    scene.add(webGlow);
    
    const mobileGlow = new THREE.Mesh(iconGeometry, glowMaterial.clone());
    mobileGlow.position.copy(mobileIcon.position);
    mobileGlow.scale.multiplyScalar(1.5);
    scene.add(mobileGlow);
    
    const marketingGlow = new THREE.Mesh(iconGeometry, glowMaterial.clone());
    marketingGlow.position.copy(marketingIcon.position);
    marketingGlow.scale.multiplyScalar(1.5);
    scene.add(marketingGlow);
    
    // Position camera
    camera.position.z = 5;
    
    // Variables for animation
    let time = 0;
    let mouseX = 0;
    let mouseY = 0;
    
    // Track mouse movement
    document.addEventListener('mousemove', (event) => {
        mouseX = (event.clientX / window.innerWidth) * 2 - 1;
        mouseY = -(event.clientY / window.innerHeight) * 2 + 1;
    });
    
    // Handle window resize
    window.addEventListener('resize', () => {
        camera.aspect = container.clientWidth / container.clientHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(container.clientWidth, container.clientHeight);
    });
    
    // Check if container is in viewport
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animate();
            }
        });
    }, { threshold: 0.1 });
    
    observer.observe(container);
    
    // Animation loop
    function animate() {
        requestAnimationFrame(animate);
        
        time += 0.02;
        
        // Update shader uniforms
        webGlow.material.uniforms.time.value = time;
        mobileGlow.material.uniforms.time.value = time + 0.5;
        marketingGlow.material.uniforms.time.value = time + 1;
        
        // Rotate icons based on mouse position
        webIcon.rotation.y = mouseX * 0.2;
        webIcon.rotation.x = mouseY * 0.2;
        
        mobileIcon.rotation.y = mouseX * 0.2;
        mobileIcon.rotation.x = mouseY * 0.2;
        
        marketingIcon.rotation.y = mouseX * 0.2;
        marketingIcon.rotation.x = mouseY * 0.2;
        
        // Match glow rotations
        webGlow.rotation.copy(webIcon.rotation);
        mobileGlow.rotation.copy(mobileIcon.rotation);
        marketingGlow.rotation.copy(marketingIcon.rotation);
        
        // Breathing animation
        const breathingScale = 1 + Math.sin(time * 0.5) * 0.05;
        webIcon.scale.set(breathingScale, breathingScale, breathingScale);
        mobileIcon.scale.set(breathingScale, breathingScale, breathingScale);
        marketingIcon.scale.set(breathingScale, breathingScale, breathingScale);
        
        renderer.render(scene, camera);
    }
}