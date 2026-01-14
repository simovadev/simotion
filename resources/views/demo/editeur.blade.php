<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Éditeur 3D - Animation Apple</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', sans-serif;
            overflow-x: hidden;
            background: #fafafa;
        }

        #root {
            width: 100%;
            height: 600vh;
            position: relative;
        }

        .canvas-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            z-index: 0;
        }

        canvas {
            display: block;
            width: 100%;
            height: 100%;
        }

        .content-overlay {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 10;
        }

        header {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            padding: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo svg {
            width: 24px;
            height: 24px;
            fill: #1d1d1f;
        }

        nav {
            display: flex;
            gap: 2rem;
            font-size: 14px;
            color: #6e6e73;
        }

        nav span {
            cursor: pointer;
            transition: color 0.3s;
            pointer-events: auto;
        }

        nav span:hover {
            color: #1d1d1f;
        }

        .btn-shop {
            pointer-events: auto;
            padding: 10px 20px;
            background: #0071e3;
            color: white;
            border: none;
            border-radius: 980px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.3s;
        }

        .btn-shop:hover {
            background: #0077ed;
        }

        .text-section {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            opacity: 0;
            transition: opacity 0.5s ease-out;
        }

        .text-content {
            max-width: 600px;
            padding: 2rem;
        }

        .text-content .subtitle {
            color: #6e6e73;
            font-size: 12px;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 1rem;
            font-weight: 500;
        }

        .text-content h1 {
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 600;
            color: #1d1d1f;
            margin-bottom: 1.5rem;
            line-height: 1.1;
        }

        .text-content p {
            font-size: 1.125rem;
            color: #6e6e73;
            line-height: 1.6;
        }

        .scroll-indicator {
            position: absolute;
            bottom: 3rem;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.75rem;
            opacity: 0;
            animation: fadeInBounce 1s ease-out 0.5s forwards;
        }

        @keyframes fadeInBounce {
            0% {
                opacity: 0;
                transform: translate(-50%, -20px);
            }
            100% {
                opacity: 1;
                transform: translate(-50%, 0);
            }
        }

        .scroll-indicator span {
            font-size: 11px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: #6e6e73;
            font-weight: 500;
        }

        .scroll-indicator svg {
            width: 20px;
            height: 20px;
            stroke: #6e6e73;
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(10px);
            }
        }

        .progress-counter {
            position: fixed;
            bottom: 2.5rem;
            left: 2.5rem;
            z-index: 20;
            font-size: 2rem;
            font-weight: 600;
            color: #1d1d1f;
        }

        .progress-counter span {
            color: #6e6e73;
            font-size: 0.875rem;
            margin-left: 0.25rem;
        }

        .loading {
            position: fixed;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fafafa;
            z-index: 100;
            font-size: 1.25rem;
            color: #1d1d1f;
        }

        @media (max-width: 768px) {
            nav {
                display: none;
            }

            header {
                padding: 1.5rem;
            }

            .text-content h1 {
                font-size: 2rem;
            }

            .text-content p {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <div id="loading" class="loading">Chargement de l'éditeur 3D...</div>
    <div id="root">
        <div class="canvas-container" id="canvas-container"></div>

        <div class="content-overlay">
            <header>
                <div class="logo">
                    <svg viewBox="0 0 24 24">
                        <path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.81.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M13 3.5c.73-.83 1.94-1.46 2.94-1.5.13 1.17-.34 2.35-1.04 3.19-.69.85-1.83 1.51-2.95 1.42-.15-1.15.41-2.35 1.05-3.11z"/>
                    </svg>
                </div>
                <nav>
                    <span>Watch</span>
                    <span>iPhone</span>
                    <span>Mac</span>
                    <span>Comparer</span>
                </nav>
                <button class="btn-shop">Boutique</button>
            </header>

            <div id="text-sections"></div>

            <div class="scroll-indicator">
                <span>Scroll pour explorer</span>
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                </svg>
            </div>
        </div>

        <div class="progress-counter">
            <span id="progress-number">01</span>
            <span>/03</span>
        </div>
    </div>

    <script type="importmap">
    {
        "imports": {
            "three": "https://cdn.jsdelivr.net/npm/three@0.182.0/build/three.module.js",
            "react": "https://esm.sh/react@19.2.0",
            "react-dom": "https://esm.sh/react-dom@19.2.0",
            "react-dom/client": "https://esm.sh/react-dom@19.2.0/client",
            "@react-three/fiber": "https://esm.sh/@react-three/fiber@9.5.0",
            "@react-three/drei": "https://esm.sh/@react-three/drei@10.7.7"
        }
    }
    </script>

    <script type="module">
        import * as THREE from 'three';
        import React from 'react';
        import { createRoot } from 'react-dom/client';
        import { Canvas, useFrame, useThree } from '@react-three/fiber';
        import { useGLTF, Environment, ContactShadows } from '@react-three/drei';

        // Text sections data will be generated dynamically
        let textSections = [];
        let totalModels = 0;

        // Fetch models to generate sections dynamically
        fetch('/api/scan-models?path=/models')
            .then(response => response.json())
            .then(data => {
                if (Array.isArray(data)) {
                    totalModels = data.length;

                    // Generate text sections based on number of models
                    textSections = data.map((model, index) => {
                        const sectionSize = 1 / (totalModels + 1);
                        return {
                            id: `section-${index + 1}`,
                            subtitle: 'Modèle 3D',
                            title: model.name,
                            description: `Découvrez le ${model.name} en 3D avec une animation immersive.`,
                            scrollStart: sectionSize * index,
                            scrollEnd: sectionSize * (index + 2)
                        };
                    });

                    // Update text sections in DOM
                    updateTextSections();
                    // Update progress counter
                    const progressSpan = document.querySelector('.progress-counter span:last-child');
                    if (progressSpan) {
                        progressSpan.textContent = '/' + String(totalModels).padStart(2, '0');
                    }
                }
            })
            .catch(error => {
                console.error('Error loading models for sections:', error);
                // Fallback to default sections
                textSections = [
                    {
                        id: 'section-1',
                        subtitle: 'Innovation',
                        title: 'Design qui inspire',
                        description: 'Découvrez l\'excellence du design 3D à travers une expérience immersive.',
                        scrollStart: 0,
                        scrollEnd: 1
                    }
                ];
                updateTextSections();
            });

        function updateTextSections() {
            const textSectionsContainer = document.getElementById('text-sections');
            textSectionsContainer.innerHTML = '';
            textSections.forEach(section => {
                const div = document.createElement('div');
                div.className = 'text-section';
                div.id = section.id;
                div.innerHTML = `
                    <div class="text-content">
                        <p class="subtitle">${section.subtitle}</p>
                        <h1>${section.title}</h1>
                        <p>${section.description}</p>
                    </div>
                `;
                textSectionsContainer.appendChild(div);
            });
        }


        // Scroll progress tracking
        let scrollProgress = 0;

        function updateScrollProgress() {
            const scrollTop = window.scrollY;
            const scrollHeight = document.body.scrollHeight - window.innerHeight;
            scrollProgress = Math.min(Math.max(scrollTop / scrollHeight, 0), 1);

            // Update text sections opacity
            textSections.forEach(section => {
                const element = document.getElementById(section.id);
                if (scrollProgress >= section.scrollStart && scrollProgress <= section.scrollEnd) {
                    const localProgress = (scrollProgress - section.scrollStart) / (section.scrollEnd - section.scrollStart);
                    const opacity = localProgress < 0.2 ? localProgress * 5 :
                                   localProgress > 0.8 ? (1 - localProgress) * 5 : 1;
                    element.style.opacity = Math.max(0, Math.min(1, opacity));
                } else {
                    element.style.opacity = 0;
                }
            });

            // Update progress counter
            const currentSection = Math.min(Math.floor(scrollProgress * textSections.length) + 1, textSections.length);
            document.getElementById('progress-number').textContent = String(currentSection).padStart(2, '0');

            // Hide scroll indicator
            const scrollIndicator = document.querySelector('.scroll-indicator');
            if (scrollProgress > 0.05) {
                scrollIndicator.style.opacity = 0;
            } else {
                scrollIndicator.style.opacity = 1;
            }
        }

        window.addEventListener('scroll', updateScrollProgress, { passive: true });
        updateScrollProgress();

        // Camera Controller
        function CameraController() {
            const { camera } = useThree();

            useFrame(() => {
                // Camera animation based on scroll
                const targetX = Math.sin(scrollProgress * Math.PI * 2) * 20;
                const targetY = 5 + scrollProgress * 10;
                const targetZ = 50 - scrollProgress * 30;

                camera.position.x += (targetX - camera.position.x) * 0.05;
                camera.position.y += (targetY - camera.position.y) * 0.05;
                camera.position.z += (targetZ - camera.position.z) * 0.05;

                camera.lookAt(0, 0, 0);
            });

            return null;
        }

        // Product Model Component
        function ProductModel({ url, position, rotation, scale, visible }) {
            const groupRef = React.useRef();
            const { scene } = useGLTF(url);
            const clonedScene = React.useMemo(() => {
                const clone = scene.clone();
                clone.traverse((child) => {
                    if (child.isMesh) {
                        child.material = child.material.clone();
                        child.material.transparent = true;
                    }
                });
                return clone;
            }, [scene]);

            useFrame(() => {
                if (!groupRef.current) return;

                groupRef.current.position.x += (position[0] - groupRef.current.position.x) * 0.1;
                groupRef.current.position.y += (position[1] - groupRef.current.position.y) * 0.1;
                groupRef.current.position.z += (position[2] - groupRef.current.position.z) * 0.1;

                groupRef.current.rotation.x += (rotation[0] - groupRef.current.rotation.x) * 0.1;
                groupRef.current.rotation.y += (rotation[1] - groupRef.current.rotation.y) * 0.1;
                groupRef.current.rotation.z += (rotation[2] - groupRef.current.rotation.z) * 0.1;

                const targetScale = visible ? scale : 0;
                groupRef.current.scale.x += (targetScale - groupRef.current.scale.x) * 0.1;
                groupRef.current.scale.y += (targetScale - groupRef.current.scale.y) * 0.1;
                groupRef.current.scale.z += (targetScale - groupRef.current.scale.z) * 0.1;

                clonedScene.traverse((child) => {
                    if (child.isMesh && child.material) {
                        child.material.opacity += ((visible ? 1 : 0) - child.material.opacity) * 0.1;
                    }
                });
            });

            return React.createElement('group', { ref: groupRef },
                React.createElement('primitive', { object: clonedScene })
            );
        }

        // Products Scene with dynamic models
        function ProductsScene() {
            const [models, setModels] = React.useState([]);
            const [loading, setLoading] = React.useState(true);

            React.useEffect(() => {
                // Fetch models dynamically from API
                fetch('/api/scan-models?path=/models')
                    .then(response => response.json())
                    .then(data => {
                        if (Array.isArray(data)) {
                            setModels(data);
                        }
                        setLoading(false);
                    })
                    .catch(error => {
                        console.error('Error loading models:', error);
                        setLoading(false);
                    });
            }, []);

            if (loading || models.length === 0) {
                return null;
            }

            // Calculate positions and visibility for each model
            const modelConfigs = models.map((model, index) => {
                const totalModels = models.length;
                const sectionSize = 1 / (totalModels + 1);
                const startProgress = sectionSize * index;
                const endProgress = sectionSize * (index + 2);
                const centerProgress = (startProgress + endProgress) / 2;

                // Distribute models in a circular pattern
                const angle = (index / totalModels) * Math.PI * 2;
                const radius = 10;

                return {
                    model,
                    visible: scrollProgress >= startProgress && scrollProgress <= endProgress,
                    position: [
                        Math.sin(angle) * radius,
                        -2 + (index % 2) * 2,
                        Math.cos(angle) * radius - 5
                    ],
                    rotation: [
                        Math.PI * 0.1,
                        scrollProgress * Math.PI * 2 + angle,
                        0
                    ],
                    scale: 15
                };
            });

            return React.createElement(React.Fragment, null,
                ...modelConfigs.map((config, index) =>
                    React.createElement(ProductModel, {
                        key: config.model.id,
                        url: config.model.url,
                        position: config.position,
                        rotation: config.rotation,
                        scale: config.scale,
                        visible: config.visible
                    })
                )
            );
        }

        // Main Scene
        function Scene() {
            return React.createElement(React.Fragment, null,
                React.createElement(CameraController),
                React.createElement('ambientLight', { intensity: 0.5 }),
                React.createElement('directionalLight', {
                    position: [20, 25, 15],
                    intensity: 1.8,
                    color: '#ffffff'
                }),
                React.createElement('directionalLight', {
                    position: [-15, 15, -10],
                    intensity: 0.6,
                    color: '#f0f0f5'
                }),
                React.createElement('pointLight', {
                    position: [0, 15, 5],
                    intensity: 0.4
                }),
                React.createElement(ProductsScene),
                React.createElement('mesh', {
                    rotation: [-Math.PI / 2, 0, 0],
                    position: [0, -10, 0]
                },
                    React.createElement('planeGeometry', { args: [300, 300] }),
                    React.createElement('meshStandardMaterial', {
                        color: '#f5f5f7',
                        transparent: true,
                        opacity: 0.5
                    })
                ),
                React.createElement(ContactShadows, {
                    position: [0, -10, 0],
                    opacity: 0.3,
                    scale: 100,
                    blur: 2.5
                }),
                React.createElement(Environment, { preset: 'studio' })
            );
        }

        // App Component
        function App() {
            return React.createElement(Canvas, {
                camera: { position: [0, 5, 50], fov: 28 },
                dpr: [1, 2]
            },
                React.createElement('color', { attach: 'background', args: ['#fafafa'] }),
                React.createElement(Scene)
            );
        }

        // Render
        const container = document.getElementById('canvas-container');
        const root = createRoot(container);

        // Hide loading after a short delay
        setTimeout(() => {
            document.getElementById('loading').style.display = 'none';
        }, 1000);

        root.render(React.createElement(App));
    </script>
</body>
</html>
