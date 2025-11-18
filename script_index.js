// === THREE.JS BACKGROUND ANIMATION ===
let scene, camera, renderer, starField;

function init() {
  // Buat scene
  scene = new THREE.Scene();

  // Buat kamera
  camera = new THREE.PerspectiveCamera(
    75,
    window.innerWidth / window.innerHeight,
    0.1,
    1000
  );
  camera.position.z = 400;

  // Buat renderer
  renderer = new THREE.WebGLRenderer({ alpha: true });
  renderer.setSize(window.innerWidth, window.innerHeight);
  document.getElementById("bg3d").appendChild(renderer.domElement);

  // Buat partikel bintang
  const starGeometry = new THREE.BufferGeometry();
  const starCount = 2000;
  const positions = new Float32Array(starCount * 3);

  for (let i = 0; i < starCount * 3; i++) {
    positions[i] = (Math.random() - 0.5) * 2000;
  }

  starGeometry.setAttribute("position", new THREE.BufferAttribute(positions, 3));

  const starMaterial = new THREE.PointsMaterial({
    color: 0x00ffff,
    size: 1.5,
    transparent: true,
    opacity: 0.8,
    blending: THREE.AdditiveBlending,
  });

  starField = new THREE.Points(starGeometry, starMaterial);
  scene.add(starField);

  animate();
  window.addEventListener("resize", onWindowResize);
}

function animate() {
  requestAnimationFrame(animate);

  // Gerakan lembut
  starField.rotation.x += 0.0005;
  starField.rotation.y += 0.0007;

  renderer.render(scene, camera);
}

function onWindowResize() {
  camera.aspect = window.innerWidth / window.innerHeight;
  camera.updateProjectionMatrix();
  renderer.setSize(window.innerWidth, window.innerHeight);
}

// Jalankan
init();
