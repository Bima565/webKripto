import * as THREE from 'three';

const width = window.innerWidth;
const height = window.innerHeight;

// === KAMERA ===
const camera = new THREE.PerspectiveCamera(70, width / height, 0.01, 10);
camera.position.z = 1;

// === SCENE ===
const scene = new THREE.Scene();

// === OBJEK ===
const geometry = new THREE.BoxGeometry(0.2, 0.2, 0.2);
const material = new THREE.MeshNormalMaterial();
const mesh = new THREE.Mesh(geometry, material);
scene.add(mesh);

// === RENDERER ===
const renderer = new THREE.WebGLRenderer({ antialias: true });
renderer.setSize(width, height);

// masukkan canvas ke div #bg3d
document.getElementById("bg3d").appendChild(renderer.domElement);

// === INTERAKSI MOUSE ===
let mouseX = 0, mouseY = 0;

document.addEventListener('mousemove', (event) => {
    mouseX = (event.clientX / window.innerWidth - 0.5) * 2;
    mouseY = (event.clientY / window.innerHeight - 0.5) * 2;
});

// === RESPONSIVE ===
window.addEventListener('resize', () => {
    const w = window.innerWidth;
    const h = window.innerHeight;
    
    renderer.setSize(w, h);
    camera.aspect = w / h;
    camera.updateProjectionMatrix();
});

// === ANIMASI ===
function animate(time) {

    // rotasi kotak
    mesh.rotation.x = time / 2000;
    mesh.rotation.y = time / 1000;

    // kamera mengikuti mouse (efek interaktif)
    camera.position.x += (mouseX * 0.5 - camera.position.x) * 0.05;
    camera.position.y += (-mouseY * 0.5 - camera.position.y) * 0.05;

    camera.lookAt(scene.position);

    renderer.render(scene, camera);
}

renderer.setAnimationLoop(animate);
