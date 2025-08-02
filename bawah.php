<!-- Footer -->
<footer class="bg-secondary text-white text-center py-3">
    <small>&copy; 2025 Maison de Layera. Hak Cipta Dilindungi.</small>
  </footer>

  <script>
    const form = document.getElementById("formPemesanan");
    const tabelData = document.getElementById("tabelData");

    form.addEventListener("submit", function(event) {
      event.preventDefault();
      const inputs = form.querySelectorAll("input");
      const row = document.createElement("tr");
      inputs.forEach(input => {
        const td = document.createElement("td");
        td.textContent = input.value;
        row.appendChild(td);
        input.value = "";
      });
      tabelData.appendChild(row);
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>