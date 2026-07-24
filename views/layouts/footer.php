</div> <!-- Fin de .wrapper -->

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Script para el reloj en tiempo real -->
<script>
    function updateClock() {
        const now = new Date();
        const timeStr = now.toLocaleTimeString('es-ES', { hour12: false });
        const dateStr = now.toLocaleDateString('es-ES', { day: '2-digit', month: '2-digit', year: 'numeric' });
        const clockEl = document.getElementById('realtime-clock');
        if (clockEl) {
            clockEl.textContent = `${timeStr} ${dateStr}`;
        }
    }
    
    // Actualizar cada segundo si existe el elemento
    if(document.getElementById('realtime-clock')){
        setInterval(updateClock, 1000);
        updateClock();
    }
</script>

</body>
</html>
