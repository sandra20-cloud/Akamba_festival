/* Warm sunset + cultural theme */
body {
  background-attachment: fixed;
  font-family: 'Segoe UI', system-ui, sans-serif;
}
input, select, textarea {
  background: rgba(255,255,255,0.12);
  border: 1px solid rgba(255,165,0,0.4);
  color: white;
  border-radius: 0.75rem;
  padding: 0.75rem 1rem;
}
input:focus, select:focus {
  outline: none;
  border-color: #ff6200;
  box-shadow: 0 0 0 3px rgba(255,98,0,0.3);
}
.btn-orange {
  background: #ff6200;
  transition: all 0.3s;
}
.btn-orange:hover {
  background: #e55a00;
  transform: translateY(-2px);
}
.form-card {
  background: rgba(139,69,19,0.75);
  backdrop-filter: blur(10px);
  border: 1px solid rgba(255,165,0,0.3);
  border-radius: 1.5rem;
}