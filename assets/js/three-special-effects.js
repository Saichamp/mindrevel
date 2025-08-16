/*
==================================================
dev3 solutions - Three.js Special Effects
==================================================
Author: dev3 solutions
Version: 1.0
License: MIT License
==================================================
*/

// Collection of advanced Three.js effects and visualizations for specific pages

/**
 * Interactive 3D Logo
 * Creates an interactive 3D logo for the hero section
 * @param {string} containerId - ID of the container element
 * @param {string} modelPath - Path to the 3D model
 */
function create3DLogo(containerId, modelPath = 'models/logo.gltf') {
    // Get container element
    const container = document.getElementById(containerId);
    if (!container) return;
    
    // Create scene
    const scene = new THREE.Scene();
    
    // Create camera
    const camera = new THREE.PerspectiveCamera(
        75,
        container.clientWidth / container.clientHeight,
        0.1,
        1000
    );
    camera.position.z = 5;
    
    // Create renderer
    const renderer = new THREE.WebGLRenderer({
        antialias: true,
        alpha: true
    });
    renderer.setSize(container.clientWidth, container.clientHeight);
    renderer.setPixelRatio(window.devicePixelRatio);
    container.appendChild(renderer.domElement);
    
    // Create lights
    const ambientLight = new THREE.AmbientLight(0xffffff, 0.5);
    scene.add(ambientLight);
    
    const pointLight = new THREE.PointLight(0xffffff, 1);
    pointLight.position.set(5, 5, 5);
    scene.add(pointLight);
    
    // Create material with custom shader for glowing effect
    const glowMaterial = new THREE.ShaderMaterial({
        uniforms: {
            time: { value: 0 },
            color1: { value: new THREE.Color(0x5e35b1) }, // Primary color
            color2: { value: new THREE.Color(0x2196f3) }  // Secondary color
        },
        vertexShader: `
            varying vec2 vUv;
            varying vec3 vPosition;
            varying vec3 vNormal;
            
            void main() {
                vUv = uv;
                vPosition = position;
                vNormal = normalize(normalMatrix * normal);
                gl_Position = projectionMatrix * modelViewMatrix * vec4(position, 1.0);
            }
        `,
        fragmentShader: `
            uniform float time;
            uniform vec3 color1;
            uniform vec3 color2;
            varying vec2 vUv;
            varying vec3 vPosition;
            varying vec3 vNormal;
            
            void main() {
                // Gradient based on position and time
                float pulse = (sin(time * 0.5) + 1.0) * 0.5;
                vec3 color = mix(color1, color2, pulse);
                
                // Fresnel effect for edge glow
                float fresnel = pow(1.0 - dot(vNormal, vec3(0.0, 0.0, 1.0)), 2.0);
                fresnel = fresnel * 0.5 + 0.5;
                
                // Add pulsing glow to edges
                float glowPulse = (sin(time + vPosition.x * 2.0) + 1.0) * 0.5;
                fresnel = mix(fresnel, 1.0, glowPulse * 0.3);
                
                // Final color with fresnel effect
                vec3 finalColor = mix(color, vec3(1.0), fresnel * 0.5);
                
                gl_FragColor = vec4(finalColor, 1.0);
            }
        `,
        side: THREE.DoubleSide
    });
    
    // Load 3D model
    const loader = new THREE.GLTFLoader();
    
    // Create placeholder geometry while model loads
    const geometry = new THREE.TorusKnotGeometry(1, 0.3, 100, 16);
    const material = new THREE.MeshStandardMaterial({
        color: 0x5e35b1,
        metalness: 0.7,
        roughness: 0.3
    });
    const placeholder = new THREE.Mesh(geometry, material);
    scene.add(placeholder);
    
    // Load actual model
    loader.load(
        modelPath,
        (gltf) => {
            // Remove placeholder
            scene.remove(placeholder);
            
            // Add model to scene
            const model = gltf.scene;
            
            // Apply custom material to all meshes
            model.traverse((child) => {
                if (child.isMesh) {
                    child.material = glowMaterial;
                }
            });
            
            // Center and scale model
            const box = new THREE.Box3().setFromObject(model);
            const center = box.getCenter(new THREE.Vector3());
            model.position.sub(center);
            
            const size = box.getSize(new THREE.Vector3());
            const maxDim = Math.max(size.x, size.y, size.z);
            const scale = 2 / maxDim;
            model.scale.set(scale, scale, scale);
            
            scene.add(model);
            
            // Store model reference for animation
            logo3DModel = model;
        },
        (xhr) => {
            // Loading progress
            console.log((xhr.loaded / xhr.total * 100) + '% loaded');
        },
        (error) => {
            console.error('Error loading model:', error);
        }
    );
    
    // Variables for interaction
    let mouseX = 0;
    let mouseY = 0;
    let targetRotationX = 0;
    let targetRotationY = 0;
    
    // Track mouse movement
    container.addEventListener('mousemove', (event) => {
        const rect = container.getBoundingClientRect();
        mouseX = ((event.clientX - rect.left) / container.clientWidth) * 2 - 1;
        mouseY = -((event.clientY - rect.top) / container.clientHeight) * 2 + 1;
        
        targetRotationY = mouseX * 0.5;
        targetRotationX = mouseY * 0.5;
    });
    
    // Handle window resize
    window.addEventListener('resize', () => {
        camera.aspect = container.clientWidth / container.clientHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(container.clientWidth, container.clientHeight);
    });
    
    // Animation variables
    let logo3DModel = placeholder;
    let time = 0;
    
    // Animation loop
    function animate() {
        requestAnimationFrame(animate);
        
        time += 0.01;
        
        // Update shader uniform
        if (glowMaterial.uniforms) {
            glowMaterial.uniforms.time.value = time;
        }
        
        // Rotate model based on mouse position with smooth easing
        if (logo3DModel) {
            logo3DModel.rotation.y += (targetRotationY - logo3DModel.rotation.y) * 0.05;
            logo3DModel.rotation.x += (targetRotationX - logo3DModel.rotation.x) * 0.05;
            
            // Add subtle floating animation
            logo3DModel.position.y = Math.sin(time) * 0.1;
        }
        
        renderer.render(scene, camera);
    }
    
    animate();
}

/**
 * Floating Tech Icons
 * Creates floating 3D tech icons for the services or skills section
 * @param {string} containerId - ID of the container element
 * @param {Array} icons - Array of icon details
 */
function createFloatingTechIcons(containerId, icons = []) {
    // Default icons if none provided
    if (icons.length === 0) {
        icons = [
            { name: 'HTML5', color: '#e34f26', position: [-3, 0, 0] },
            { name: 'CSS3', color: '#264de4', position: [-1.5, 1, 0] },
            { name: 'JavaScript', color: '#f7df1e', position: [0, 0, 0] },
            { name: 'React', color: '#61dafb', position: [1.5, 1, 0] },
            { name: 'Node.js', color: '#339933', position: [3, 0, 0] }
        ];
    }
    
    // Get container element
    const container = document.getElementById(containerId);
    if (!container) return;
    
    // Create scene
    const scene = new THREE.Scene();
    
    // Create camera
    const camera = new THREE.PerspectiveCamera(
        60,
        container.clientWidth / container.clientHeight,
        0.1,
        1000
    );
    camera.position.z = 5;
    
    // Create renderer
    const renderer = new THREE.WebGLRenderer({
        antialias: true,
        alpha: true
    });
    renderer.setSize(container.clientWidth, container.clientHeight);
    renderer.setPixelRatio(window.devicePixelRatio);
    container.appendChild(renderer.domElement);
    
    // Create lights
    const ambientLight = new THREE.AmbientLight(0xffffff, 0.5);
    scene.add(ambientLight);
    
    const directionalLight = new THREE.DirectionalLight(0xffffff, 0.8);
    directionalLight.position.set(1, 1, 1);
    scene.add(directionalLight);
    
    // Create icon objects
    const iconObjects = [];
    
    icons.forEach((icon) => {
        const group = new THREE.Group();
        
        // Create text geometry
        const loader = new THREE.FontLoader();
        loader.load('https://threejs.org/examples/fonts/helvetiker_bold.typeface.json', function(font) {
            const textGeometry = new THREE.TextGeometry(icon.name, {
                font: font,
                size: 0.3,
                height: 0.05,
                curveSegments: 12,
                bevelEnabled: true,
                bevelThickness: 0.01,
                bevelSize: 0.01,
                bevelOffset: 0,
                bevelSegments: 5
            });
            
            // Center text geometry
            textGeometry.computeBoundingBox();
            const textWidth = textGeometry.boundingBox.max.x - textGeometry.boundingBox.min.x;
            
            const textMaterial = new THREE.MeshStandardMaterial({
                color: icon.color,
                metalness: 0.3,
                roughness: 0.4
            });
            
            const textMesh = new THREE.Mesh(textGeometry, textMaterial);
            textMesh.position.x = -textWidth / 2;
            
            // Create circle behind text
            const circleGeometry = new THREE.CircleGeometry(0.6, 32);
            const circleMaterial = new THREE.MeshStandardMaterial({
                color: 0xffffff,
                transparent: true,
                opacity: 0.1,
                side: THREE.DoubleSide
            });
            
            const circleMesh = new THREE.Mesh(circleGeometry, circleMaterial);
            circleMesh.position.z = -0.1;
            
            // Add glow effect
            const glowGeometry = new THREE.CircleGeometry(0.8, 32);
            const glowMaterial = new THREE.ShaderMaterial({
                uniforms: {
                    color: { value: new THREE.Color(icon.color) },
                    time: { value: 0 }
                },
                vertexShader: `
                    varying vec2 vUv;
                    void main() {
                        vUv = uv;
                        gl_Position = projectionMatrix * modelViewMatrix * vec4(position, 1.0);
                    }
                `,
                fragmentShader: `
                    uniform vec3 color;
                    uniform float time;
                    varying vec2 vUv;
                    void main() {
                        float dist = length(vUv - vec2(0.5));
                        float pulse = (sin(time * 2.0) * 0.15) + 0.85;
                        float alpha = smoothstep(0.5, 0.0, dist * pulse);
                        gl_FragColor = vec4(color, alpha * 0.3);
                    }
                `,
                transparent: true,
                side: THREE.DoubleSide
            });
            
            const glowMesh = new THREE.Mesh(glowGeometry, glowMaterial);
            glowMesh.position.z = -0.15;
            
            // Add meshes to group
            group.add(textMesh);
            group.add(circleMesh);
            group.add(glowMesh);
            
            // Position group
            group.position.set(
                icon.position[0],
                icon.position[1],
                icon.position[2]
            );
            
            // Add to scene
            scene.add(group);
            
            // Add to icon objects
            iconObjects.push({
                group: group,
                glowMaterial: glowMaterial,
                initialY: icon.position[1],
                speed: 0.5 + Math.random() * 0.5
            });
        });
    });
    
    // Variables for interaction
    let mouseX = 0;
    let mouseY = 0;
    
    // Track mouse movement
    container.addEventListener('mousemove', (event) => {
        const rect = container.getBoundingClientRect();
        mouseX = ((event.clientX - rect.left) / container.clientWidth) * 2 - 1;
        mouseY = -((event.clientY - rect.top) / container.clientHeight) * 2 + 1;
    });
    
    // Handle window resize
    window.addEventListener('resize', () => {
        camera.aspect = container.clientWidth / container.clientHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(container.clientWidth, container.clientHeight);
    });
    
    // Animation variables
    let time = 0;
    
    // Animation loop
    function animate() {
        requestAnimationFrame(animate);
        
        time += 0.01;
        
        // Update and animate icons
        iconObjects.forEach((icon, index) => {
            if (icon.group) {
                // Floating animation
                icon.group.position.y = icon.initialY + Math.sin(time * icon.speed) * 0.2;
                
                // Rotation animation
                icon.group.rotation.y = Math.sin(time * 0.2) * 0.1;
                
                // Update glow effect
                if (icon.glowMaterial && icon.glowMaterial.uniforms) {
                    icon.glowMaterial.uniforms.time.value = time;
                }
                
                // Interactive movement based on mouse position
                icon.group.position.x += (mouseX * 0.5 - icon.group.position.x) * 0.01;
                icon.group.position.y += (mouseY * 0.5 + icon.initialY - icon.group.position.y) * 0.01;
            }
        });
        
        renderer.render(scene, camera);
    }
    
    animate();
}

/**
 * 3D Terrain Visualization
 * Creates an interactive 3D terrain visualization
 * @param {string} containerId - ID of the container element
 */
function create3DTerrain(containerId) {
    // Get container element
    const container = document.getElementById(containerId);
    if (!container) return;
    
    // Create scene
    const scene = new THREE.Scene();
    
    // Create camera
    const camera = new THREE.PerspectiveCamera(
        60,
        container.clientWidth / container.clientHeight,
        0.1,
        1000
    );
    camera.position.set(0, 1.5, 4);
    
    // Create renderer
    const renderer = new THREE.WebGLRenderer({
        antialias: true,
        alpha: true
    });
    renderer.setSize(container.clientWidth, container.clientHeight);
    renderer.setPixelRatio(window.devicePixelRatio);
    container.appendChild(renderer.domElement);
    
    // Create lights
    const ambientLight = new THREE.AmbientLight(0x404040, 0.6);
    scene.add(ambientLight);
    
    const directionalLight = new THREE.DirectionalLight(0xffffff, 1);
    directionalLight.position.set(1, 1, 1);
    scene.add(directionalLight);
    
    // Create terrain material with custom shader
    const terrainMaterial = new THREE.ShaderMaterial({
        uniforms: {
            time: { value: 0 },
            color1: { value: new THREE.Color(0x5e35b1) }, // Primary color
            color2: { value: new THREE.Color(0x2196f3) }  // Secondary color
        },
        vertexShader: `
            uniform float time;
            varying vec2 vUv;
            varying float vElevation;
            
            // Simplex noise functions
            vec3 mod289(vec3 x) { return x - floor(x * (1.0 / 289.0)) * 289.0; }
            vec4 mod289(vec4 x) { return x - floor(x * (1.0 / 289.0)) * 289.0; }
            vec4 permute(vec4 x) { return mod289(((x*34.0)+1.0)*x); }
            vec4 taylorInvSqrt(vec4 r) { return 1.79284291400159 - 0.85373472095314 * r; }
            
            float snoise(vec3 v) {
                const vec2 C = vec2(1.0/6.0, 1.0/3.0);
                const vec4 D = vec4(0.0, 0.5, 1.0, 2.0);
                
                // First corner
                vec3 i = floor(v + dot(v, C.yyy));
                vec3 x0 = v - i + dot(i, C.xxx);
                
                // Other corners
                vec3 g = step(x0.yzx, x0.xyz);
                vec3 l = 1.0 - g;
                vec3 i1 = min(g.xyz, l.zxy);
                vec3 i2 = max(g.xyz, l.zxy);
                
                vec3 x1 = x0 - i1 + C.xxx;
                vec3 x2 = x0 - i2 + C.yyy;
                vec3 x3 = x0 - D.yyy;
                
                // Permutations
                i = mod289(i);
                vec4 p = permute(permute(permute(
                           i.z + vec4(0.0, i1.z, i2.z, 1.0))
                         + i.y + vec4(0.0, i1.y, i2.y, 1.0))
                         + i.x + vec4(0.0, i1.x, i2.x, 1.0));
                
                // Gradients
                float n_ = 0.142857142857;
                vec3 ns = n_ * D.wyz - D.xzx;
                
                vec4 j = p - 49.0 * floor(p * ns.z * ns.z);
                
                vec4 x_ = floor(j * ns.z);
                vec4 y_ = floor(j - 7.0 * x_);
                
                vec4 x = x_ * ns.x + ns.yyyy;
                vec4 y = y_ * ns.x + ns.yyyy;
                vec4 h = 1.0 - abs(x) - abs(y);
                
                vec4 b0 = vec4(x.xy, y.xy);
                vec4 b1 = vec4(x.zw, y.zw);
                
                vec4 s0 = floor(b0) * 2.0 + 1.0;
                vec4 s1 = floor(b1) * 2.0 + 1.0;
                vec4 sh = -step(h, vec4(0.0));
                
                vec4 a0 = b0.xzyw + s0.xzyw * sh.xxyy;
                vec4 a1 = b1.xzyw + s1.xzyw * sh.zzww;
                
                vec3 p0 = vec3(a0.xy, h.x);
                vec3 p1 = vec3(a0.zw, h.y);
                vec3 p2 = vec3(a1.xy, h.z);
                vec3 p3 = vec3(a1.zw, h.w);
                
                // Normalise gradients
                vec4 norm = taylorInvSqrt(vec4(dot(p0, p0), dot(p1, p1), dot(p2, p2), dot(p3, p3)));
                p0 *= norm.x;
                p1 *= norm.y;
                p2 *= norm.z;
                p3 *= norm.w;
                
                // Mix final noise value
                vec4 m = max(0.6 - vec4(dot(x0, x0), dot(x1, x1), dot(x2, x2), dot(x3, x3)), 0.0);
                m = m * m;
                return 42.0 * dot(m * m, vec4(dot(p0, x0), dot(p1, x1), dot(p2, x2), dot(p3, x3)));
            }
            
            void main() {
                vUv = uv;
                
                // Calculate elevation using multiple noise layers
                float elevation = 0.0;
                
                // First layer - large features
                elevation += snoise(vec3(position.x * 0.5, position.y * 0.5, time * 0.1)) * 0.5;
                
                // Second layer - medium features
                elevation += snoise(vec3(position.x * 1.0, position.y * 1.0, time * 0.15)) * 0.25;
                
                // Third layer - small features
                elevation += snoise(vec3(position.x * 2.0, position.y * 2.0, time * 0.2)) * 0.125;
                
                // Store elevation for fragment shader
                vElevation = elevation;
                
                // Apply elevation to vertex
                vec3 newPosition = position;
                newPosition.z += elevation;
                
                gl_Position = projectionMatrix * modelViewMatrix * vec4(newPosition, 1.0);
            }
        `,
        fragmentShader: `
            uniform float time;
            uniform vec3 color1;
            uniform vec3 color2;
            varying vec2 vUv;
            varying float vElevation;
            
            void main() {
                // Calculate color based on elevation
                float colorMix = (vElevation + 0.5) * 0.5; // Map from [-0.5, 0.5] to [0, 0.5]
                colorMix = clamp(colorMix, 0.0, 1.0);
                
                // Mix colors based on elevation
                vec3 color = mix(color1, color2, colorMix);
                
                // Add shading based on elevation gradient
                float shading = smoothstep(0.0, 1.0, colorMix);
                color = mix(color * 0.7, color, shading);
                
                // Add time-based highlight
                float highlight = sin(time * 0.5 + vUv.x * 10.0 + vUv.y * 10.0) * 0.5 + 0.5;
                highlight = pow(highlight, 10.0) * 0.3;
                color += vec3(highlight);
                
                gl_FragColor = vec4(color, 1.0);
            }
        `,
        side: THREE.DoubleSide
    });
    
    // Create terrain geometry
    const terrainGeometry = new THREE.PlaneGeometry(4, 4, 128, 128);
    
    // Create terrain mesh
    const terrain = new THREE.Mesh(terrainGeometry, terrainMaterial);
    terrain.rotation.x = -Math.PI / 2;
    scene.add(terrain);
    
    // Add wireframe overlay
    const wireframeMaterial = new THREE.MeshBasicMaterial({
        color: 0xffffff,
        wireframe: true,
        transparent: true,
        opacity: 0.1
    });
    
    const wireframe = new THREE.Mesh(terrainGeometry, wireframeMaterial);
    wireframe.rotation.x = -Math.PI / 2;
    wireframe.position.z = 0.01; // Slightly above terrain
    scene.add(wireframe);
    
    // Variables for interaction
    let mouseX = 0;
    let mouseY = 0;
    let targetRotationX = 0;
    let targetRotationY = 0;
    
    // Track mouse movement
    container.addEventListener('mousemove', (event) => {
        const rect = container.getBoundingClientRect();
        mouseX = ((event.clientX - rect.left) / container.clientWidth) * 2 - 1;
        mouseY = -((event.clientY - rect.top) / container.clientHeight) * 2 + 1;
        
        targetRotationY = mouseX * 0.3;
        targetRotationX = mouseY * 0.2;
    });
    
    // Handle window resize
    window.addEventListener('resize', () => {
        camera.aspect = container.clientWidth / container.clientHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(container.clientWidth, container.clientHeight);
    });
    
    // Animation variables
    let time = 0;
    let rotationX = 0;
    let rotationY = 0;
    
    // Animation loop
    function animate() {
        requestAnimationFrame(animate);
        
        time += 0.01;
        
        // Update shader uniform
        terrainMaterial.uniforms.time.value = time;
        
        // Smooth rotation based on mouse position
        rotationY += (targetRotationY - rotationY) * 0.05;
        rotationX += (targetRotationX - rotationX) * 0.05;
        
        // Apply rotation
        terrain.rotation.x = -Math.PI / 2 + rotationX;
        terrain.rotation.z = rotationY;
        
        wireframe.rotation.copy(terrain.rotation);
        
        renderer.render(scene, camera);
    }
    
    animate();
}

/**
 * 3D Particle Flow
 * Creates a flowing particle system that responds to mouse movement
 * @param {string} containerId - ID of the container element
 */
function create3DParticleFlow(containerId) {
    // Get container element
    const container = document.getElementById(containerId);
    if (!container) return;
    
    // Create scene
    const scene = new THREE.Scene();
    
    // Create camera
    const camera = new THREE.PerspectiveCamera(
        75,
        container.clientWidth / container.clientHeight,
        0.1,
        1000
    );
    camera.position.z = 30;
    
    // Create renderer
    const renderer = new THREE.WebGLRenderer({
        antialias: true,
        alpha: true
    });
    renderer.setSize(container.clientWidth, container.clientHeight);
    renderer.setPixelRatio(window.devicePixelRatio);
    container.appendChild(renderer.domElement);
    
    // Create particle material with custom shader
    const particleMaterial = new THREE.ShaderMaterial({
        uniforms: {
            time: { value: 0 },
            color1: { value: new THREE.Color(0x5e35b1) }, // Primary color
            color2: { value: new THREE.Color(0x2196f3) },  // Secondary color
            pointSize: { value: 2.0 },
            mousePosition: { value: new THREE.Vector2(0, 0) }
        },
        vertexShader: `
            uniform float time;
            uniform float pointSize;
            uniform vec2 mousePosition;
            
            attribute float size;
            attribute vec3 customColor;
            
            varying vec3 vColor;
            
            void main() {
                vColor = customColor;
                
                // Base particle position
                vec3 newPosition = position;
                
                // Calculate distance from mouse
                vec4 mvPosition = modelViewMatrix * vec4(position, 1.0);
                vec2 screenPos = mvPosition.xy / mvPosition.z;
                float distToMouse = length(screenPos - mousePosition) * 10.0;
                
                // Add flow animation
                float flowX = sin(time * 0.5 + position.y * 0.1) * 2.0;
                float flowY = cos(time * 0.3 + position.x * 0.05) * 2.0;
                float flowZ = sin(time * 0.7 + position.x * 0.1 + position.y * 0.1) * 2.0;
                
                // Add mouse interaction
                float mouseInfluence = 1.0 / (1.0 + distToMouse * 0.1);
                float maxDisplacement = 5.0;
                vec2 displacement = normalize(screenPos - mousePosition) * min(mouseInfluence * maxDisplacement, maxDisplacement);
                
                // Apply flow and mouse interaction
                newPosition.x += flowX;
                newPosition.y += flowY;
                newPosition.z += flowZ;
                
                newPosition.x += displacement.x;
                newPosition.y += displacement.y;
                
                // Project position
                vec4 modelViewPosition = modelViewMatrix * vec4(newPosition, 1.0);
                gl_Position = projectionMatrix * modelViewPosition;
                
                // Set point size
                gl_PointSize = size * pointSize * (300.0 / -modelViewPosition.z);
            }
        `,
        fragmentShader: `
            uniform float time;
            uniform vec3 color1;
            uniform vec3 color2;
            
            varying vec3 vColor;
            
            void main() {
                // Calculate radial distance from center of point
                float dist = length(gl_PointCoord - vec2(0.5));
                if (dist > 0.5) discard; // Discard pixels outside circle
                
                // Calculate soft edge
                float alpha = 1.0 - smoothstep(0.3, 0.5, dist);
                
                // Add pulse effect
                float pulse = (sin(time * 2.0 + vColor.r * 10.0) * 0.5 + 0.5) * 0.3 + 0.7;
                alpha *= pulse;
                
                // Mix colors based on custom color
                vec3 finalColor = mix(color1, color2, vColor.g);
                
                // Output final color
                gl_FragColor = vec4(finalColor, alpha);
            }
        `,
        transparent: true,
        depthWrite: false,
        blending: THREE.AdditiveBlending
    });
    
    // Create particles
    const particleCount = 5000;
    const positions = new Float32Array(particleCount * 3);
    const colors = new Float32Array(particleCount * 3);
    const sizes = new Float32Array(particleCount);
    
    // Generate random particles
    for (let i = 0; i < particleCount; i++) {
        const i3 = i * 3;
        
        // Position particles in a sphere
        const radius = 20;
        const theta = Math.random() * Math.PI * 2;
        const phi = Math.acos(2 * Math.random() - 1);
        
        positions[i3] = radius * Math.sin(phi) * Math.cos(theta);
        positions[i3 + 1] = radius * Math.sin(phi) * Math.sin(theta);
        positions[i3 + 2] = radius * Math.cos(phi);
        
        // Random color attributes
        colors[i3] = Math.random();     // Used for pulse timing
        colors[i3 + 1] = Math.random(); // Used for color mixing
        colors[i3 + 2] = Math.random(); // Extra parameter if needed
        
        // Random sizes
        sizes[i] = Math.random() * 2 + 1;
    }
    
    // Create particle geometry
    const particleGeometry = new THREE.BufferGeometry();
    particleGeometry.setAttribute('position', new THREE.BufferAttribute(positions, 3));
    particleGeometry.setAttribute('customColor', new THREE.BufferAttribute(colors, 3));
    particleGeometry.setAttribute('size', new THREE.BufferAttribute(sizes, 1));
    
    // Create particle system
    const particleSystem = new THREE.Points(particleGeometry, particleMaterial);
    scene.add(particleSystem);
    
    // Variables for interaction
    let mouseX = 0;
    let mouseY = 0;
    
    // Track mouse movement
    container.addEventListener('mousemove', (event) => {
        const rect = container.getBoundingClientRect();
        mouseX = ((event.clientX - rect.left) / container.clientWidth) * 2 - 1;
        mouseY = -((event.clientY - rect.top) / container.clientHeight) * 2 + 1;
        
        // Update shader uniform
        particleMaterial.uniforms.mousePosition.value.set(mouseX, mouseY);
    });
    
    // Handle window resize
    window.addEventListener('resize', () => {
        camera.aspect = container.clientWidth / container.clientHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(container.clientWidth, container.clientHeight);
    });
    
    // Animation variables
    let time = 0;
    
    // Animation loop
    function animate() {
        requestAnimationFrame(animate);
        
        time += 0.01;
        
        // Update shader uniform
        particleMaterial.uniforms.time.value = time;
        
        // Slowly rotate the entire system
        particleSystem.rotation.y += 0.001;
        particleSystem.rotation.x += 0.0005;
        
        renderer.render(scene, camera);
    }
    
    animate();
}

// Export functions
window.ThreeJSEffects = {
    create3DLogo,
    createFloatingTechIcons,
    create3DTerrain,
    create3DParticleFlow
};