const puppeteer = require('puppeteer');
const fs = require('fs');

(async () => {
    const browser = await puppeteer.launch({
        headless: false,
        executablePath: 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe' // Cambia esto por la ruta correcta
    });

    const page = await browser.newPage();

    await page.goto('https://www.diariooficial.gob.mx/');

    // Busca "equivalencia" en la página principal
    await page.waitForSelector('input[name="textobusqueda"]');
    await page.type('input[name="textobusqueda"]', 'equivalencia');
    await page.keyboard.press('Enter');

    // Espera que aparezcan resultados y selecciona el primer enlace con <u>
    await page.waitForSelector('u');
    const target = await page.evaluateHandle(() => {
        return Array.from(document.querySelectorAll('u')).find(el => el.innerText.includes('Equivalencia de las monedas de diversos países con el dólar de los Estados Unidos de América, correspondiente'));
    });

    if (target) {
        await target.click();
    } else {
        console.log('No se encontró el enlace deseado.');
        await browser.close();
        return;
    }

    // Espera la carga de la nueva página
    await page.waitForNavigation();

    // Busca y haz clic en el enlace de "visualizar correctamente" (si existe)
    const popupLinkSelector = 'a.txt_blanco2';
    const popupExists = await page.$(popupLinkSelector);

    if (popupExists) {
        // Obtén el atributo href del enlace para abrir la nueva página
        const popupUrl = await page.evaluate((selector) => {
            return document.querySelector(selector).href;
        }, popupLinkSelector);

        // Abre la nueva página en otra pestaña
        const popupPage = await browser.newPage();
        await popupPage.goto(popupUrl);

        // Espera la tabla en la página de la nueva pestaña
        await popupPage.waitForSelector('table');

        // Extrae el contenido de la tabla
        const tableData = await popupPage.evaluate(() => {
            const rows = Array.from(document.querySelectorAll('table tr'));
            const filteredRows = rows.map(row => {
                const cells = Array.from(row.querySelectorAll('td'));
                return cells.map(cell => cell.innerText.trim());
            }).filter(cells => cells.length === 3);

            return filteredRows.map(([pais, moneda, valor]) => ({
                país: pais,
                moneda: moneda,
                valor: parseFloat(valor.replace(',', ''))
            }));
        });

        // Guarda los datos extraídos en un archivo JSON
        fs.writeFileSync('Cambios_Pruebas.json', JSON.stringify(tableData, null, 2), 'utf-8');
        console.log('Datos extraídos y guardados en Cambios_Pruebas.json');

        // Cierra la pestaña del popup
        await popupPage.close();
    } else {
        console.log('No se encontró el enlace de "visualizar correctamente".');
    }

    // Cierra el navegador
    await browser.close();
})();
