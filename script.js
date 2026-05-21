const display = document.getElementById("display");

function appendValue(value) {
    display.value += value;
}

function clearDisplay() {
    display.value = "";
}

function deleteLast() {
    display.value = display.value.slice(0, -1);
}

function calculate() {

    try {

        const calculation = display.value;
        const result = eval(calculation);

        display.value = result;

        saveCalculation(calculation, result);

    } catch (error) {
        display.value = "Error";
    }
}

function saveCalculation(calculation, result) {

    fetch("save_calculation.php", {

        method: "POST",

        headers: {
            "Content-Type": "application/json"
        },

        body: JSON.stringify({
            username: username,
            calculation: calculation,
            result: result
        })
    })
        .then(response => response.text())
        .then(data => {
            console.log(data);
        });
}