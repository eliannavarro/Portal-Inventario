document.addEventListener("DOMContentLoaded", function () {
    const indicators = document.querySelectorAll(".stock-indicator");

    indicators.forEach(indicator => {
        const stock = parseInt(indicator.dataset.stock, 10);
        const stockMin = parseInt(indicator.dataset.stockMin, 10);

        let percentage = (stock / stockMin) * 100;  // Ahora stock_min es el 100%

        if (percentage > 100) percentage = 100; // Máximo 100%
        if (percentage < 0) percentage = 0; // Evitar negativos

        // Determinar color
        let color = "#4CAF50"; // Verde (Stock suficiente)
        if (percentage <= 33.3) {
            color = "#FF0000"; // Rojo (Stock crítico)
        } else if (percentage <= 66.6) {
            color = "#FFC107"; // Amarillo (Stock medio)
        }

        // Actualizar el gráfico
        const circle = indicator.querySelector(".circle");
        circle.style.stroke = color;
        circle.style.strokeDasharray = `${percentage}, 100`;

        // Mostrar el porcentaje
        const percentageText = indicator.querySelector(".stock-percentage");
        percentageText.textContent = `${Math.round(percentage)}%`;
    });
});
