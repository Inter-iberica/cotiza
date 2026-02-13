const fs = require('fs');

// Rutas de los archivos
const cambioFile = './Cambio.js';
const cambiosPruebasFile = './Cambios_Pruebas.json';

// Función principal
async function actualizarCambios() {
    try {
        // Leer archivo Cambio.js
        const cambioData = JSON.parse(fs.readFileSync(cambioFile, 'utf8'));

        // Leer archivo Cambios_Pruebas.json
        const cambiosPruebasData = JSON.parse(fs.readFileSync(cambiosPruebasFile, 'utf8'));

        // --- Actualización desde la sección "indicadores" ---
        if (cambiosPruebasData.indicadores) {
            cambiosPruebasData.indicadores.forEach(indicador => {
                // Buscar en Cambio.js por moneda "PESOE" (ejemplo específico)
                const cambioObj = cambioData.find(entry => entry.moneda === "PESOE");
                if (cambioObj && indicador.titulo === "DOLAR") {
                    cambioObj.valor = indicador.descripcion;
                }
            });
        }

        // --- Actualización desde la sección "equivalencias" ---
        if (cambiosPruebasData.equivalencias) {
            cambiosPruebasData.equivalencias.forEach(equivalencia => {
                // Limpiar el nombre de la moneda (eliminar "/")
                const monedaLimpia = equivalencia.moneda.replace(/\s?\d*\/$/, '').trim();

                // Buscar el objeto correspondiente en Cambio.js
                const cambioObj = cambioData.find(cambio =>
                    cambio.país === equivalencia.país && cambio.moneda === monedaLimpia
                );

                // Actualizar el valor si existe la coincidencia
                if (cambioObj) {
                    cambioObj.valor = equivalencia.valor;
                }
            });
        }

        // --- Cálculo de EURO A PESOS ---
        const cambioDolar = cambioData.find(entry => entry.país === "DOLAR A PESO" && entry.moneda === "PESOE");
        const cambioEuro = cambioData.find(entry => entry.país === "Unión Monetaria Europea" && entry.moneda === "Euro");

        if (cambioDolar && cambioEuro) {
            const valorDolar = parseFloat(cambioDolar.valor);
            const valorEuro = parseFloat(cambioEuro.valor);

            if (!isNaN(valorDolar) && !isNaN(valorEuro)) {
                // Calcular EURO A PESOS
                const tasaEuroAPesos = valorDolar * valorEuro;

                // Verificación de la tasa calculada
                console.log("Tasa EURO A PESOS calculada: ", tasaEuroAPesos);

                // Actualizar el valor en el objeto "EURO A PESOS"
                const euroAPesosObj = cambioData.find(entry => entry.país === "EURO A PESOS" && entry.moneda === "PESO");
                if (euroAPesosObj) {
                    euroAPesosObj.valor = tasaEuroAPesos;
                }
            } else {
                console.error("Valores inválidos para DOLAR A PESO o UNION MONETARIA EUROPEA.");
            }
        } else {
            console.error("No se encontraron los valores de DOLAR A PESO o UNION MONETARIA EUROPEA.");
        }

        // Guardar los cambios en Cambio.js
        fs.writeFileSync(cambioFile, JSON.stringify(cambioData, null, 4), 'utf8');
        console.log("Archivo Cambio.js actualizado correctamente.");
    } catch (error) {
        console.error("Error al actualizar el archivo:", error.message);
    }
}

actualizarCambios();
