const apiKey = "adab4057ec32a4664190bbb4bb800a4f"
let defcity ="tansen"


async function fetchWeatherData(city){
    try {
        //const apiUrl = `https://api.openweathermap.org/data/2.5/weather?q=${city}&appid=${apiKey}`
        const response = await fetch(`http://localhost/Prototype2/connection.php?q=${city}`);
        const data = await response.json(); 
        const iconurl =  `http://openweathermap.org/img/wn/${data[0].weathericon}@2x.png`    
        console.log(data);

        //Calculating date using timezone
        const timezoneoffset = data[0].timezone
        const newTime = new Date();
        const utc = newTime.getTime() + (newTime.getTimezoneOffset() * 60 * 1000);
        const dateTime = new Date(utc + timezoneoffset * 1000);
        console.log(dateTime);
        const date = dateTime.toDateString();
        const time = dateTime.toTimeString().split(' ')[0]
        console.log(date,time);
        //DOM manipulation to output data
        document.getElementById("myParagraph").innerHTML = data[0].descrip.toUpperCase();
        tempInC = (data[0].temperature)-273.15
        document.getElementById("Temp").innerHTML = tempInC.toPrecision(3)+'\u00B0'+'C';
        document.getElementById("Humi").innerHTML = data[0].humidity+" %";
        document.getElementById("Pres").innerHTML = data[0].pressure+" hPa";
        document.getElementById("Wind").innerHTML = data[0].wind+" m/s";
        document.getElementById("Winddir").innerHTML = data[0].winddirection+"\u00B0";
        document.getElementById("Weathericon").innerHTML = `<img src="${iconurl}">`
        document.getElementById("Date").innerHTML = date
        document.getElementById("Time").innerHTML = time
        document.getElementById("Location").innerHTML = data[0].city



    } catch (err) {
        console.log(err);
    }
}
//calling function for default city 
fetchWeatherData(defcity);
document.getElementById("searchbutton").addEventListener("click", () => { 
    const cityName = document.getElementById("search").value;
    console.log(cityName)
    fetchWeatherData(cityName);
    document.getElementById("search").value = "";
})