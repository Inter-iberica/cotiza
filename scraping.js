const puppeteer = require('puppeteer');
const fs = require('fs');

(async() => {
    const browser = await puppeteer.launch({ headless: false });
    const page = await browser.newPage();

    await page.goto('https://dof.gob.mx/');

    // Espera el campo de búsqueda y escribe "equivalencia", luego presiona Enter
    await page.waitForSelector('input[name="textobusqueda"]');
    await page.type('input[name="textobusqueda"]', 'equivalencia');
    await page.keyboard.press('Enter');

    // Espera que aparezcan resultados y selecciona el primer <u> para hacer clic
    await page.waitForSelector('u'); // Espera el primer <u> en la página
    await page.click('u'); // Hace clic en el primer <u> encontrado

    // Espera a que la página cargue completamente y detecta la primera tabla
    await page.waitForSelector('table'); // Espera que haya una tabla en la página

    // Extrae el contenido de la tabla de monedas
    const tableData = await page.evaluate(() => {
        const rows = Array.from(document.querySelectorAll('table tr')); // Obtiene todas las filas de la tabla

        // Filtra las filas que contienen tres celdas (país, moneda y valor)
        const filteredRows = rows.map(row => {
                const cells = Array.from(row.querySelectorAll('td')); // Obtiene todas las celdas de la fila
                return cells.map(cell => cell.innerText.trim()); // Extrae el texto de cada celda
            })
            .filter(cells => cells.length === 3); // Filtra solo las filas que contienen tres elementos (país, moneda, valor)

        return filteredRows;
    });

    // Guarda los datos extraídos en un archivo JSON
    fs.writeFileSync('equivalencia_monedas.json', JSON.stringify(tableData, null, 2));

    console.log('Datos de equivalencia de monedas han sido guardados en equivalencia_monedas.json');

    await browser.close();
})();