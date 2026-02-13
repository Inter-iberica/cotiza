// Función para guardar todos los valores en localStorage
document.getElementById('guardarValores').addEventListener('click', () => {
    const formulario = document.forms[0]; // Tomamos el primer formulario de la página
    const data = {};

    // Recorremos todos los elementos del formulario
    for (let element of formulario.elements) {
        if (element.type === "text" || element.type === "textarea" || element.type === "select-one") {
            data[element.name] = element.value; // Guardamos el valor de cada elemento
        }
    }

    // Guardamos los datos en localStorage
    localStorage.setItem('formData', JSON.stringify(data));
    alert('Valores guardados exitosamente!');
});

// Función para cargar los valores guardados en la página
function cargarValores() {
    const savedData = JSON.parse(localStorage.getItem('formData'));

    if (savedData) {
        const formulario = document.forms[0]; // Tomamos el primer formulario de la página

        // Recorremos todos los elementos del formulario para restaurar sus valores
        for (let element of formulario.elements) {
            if (savedData[element.name] !== undefined) {
                element.value = savedData[element.name]; // Restauramos el valor
            }
        }
    }
}

// Cargar los valores guardados al cargar la página
window.onload = cargarValores;