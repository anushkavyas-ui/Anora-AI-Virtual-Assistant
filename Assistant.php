<!DOCTYPE html>
<html lang="en">
<head>
    
    <title>Anora-AI</title>
   
         <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:sans-serif;
        }

        body{
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:#000;
        }

        .container{
            width: 450px;
            padding:35px;
            text-align:center;
            background: rgba(186, 90, 152, 0.05);
            border-radius:25px;
            border:1px solid rgba(255,255,255,.1);
            box-shadow:0 0 30px rgba(0,255,255,.15);
        }
        h1{
            color:#fff;
            margin-bottom:20px;
        }
       .robo {
         width: 350px;
         height: 350px; 
         border-radius:50%;
         margin:0 auto 20px;
         overflow:hidden;

        }
           
        .robo img{
            width: 100%;
            height:100%;
            object-fit:cover;
            transform: scale(1.3);
        }

        button{
            border:none;
            padding:15px 30px;
            border-radius:50px;
            background:#7C6CF2;
            color:#000;
            font-size:18px;
            font-weight:bold;
            cursor:pointer;
             }
        button:hover{
            transform:scale(1.05);
        }

        .Anora-orb{
            display:none;
        }
        .Anora-orb img{
            width: 180px;
            height:180px;
            margin:10px auto;
            border-radius:50%;
        }
        #result{
            margin-top:20px;
            color:#fff;
            padding:15px;
            background:rgba(255,255,255,.08);
            border-radius:15px;
            min-height:60px;
        }
        #status {
            color:#00e5ff;
            margin-top:10px;
        }
        body { 
            height: auto;
            min-height: 100vh;
            padding: 20px;
         }
        .container {
            width: 100%;
            max-width: 450px;
            padding: 25px;
         }
        h1 { 
            font-size: 26px;
         }
        .robo {
            width: 230px;
            height: 230px;
         }
        #status { 
            font-weight: bold;
         }

        </style>
</head>
<body>
    <div class ="container">
       <h1> Anora-AI Virtual Assistant </h1>
        <div class="robo">
            <img src="robo.jpg">
</div>
   <button id="btn">
       🎙️ Start Listening
</button>

<div class="Anora-orb" id="orb">
    <img src="listener.gif">
   </div>

   <div id="result">
    Waiting for command
   </div>

    <div id="status">
      Idle
   </div>
</div>

<script>

    const btn = document.getElementById("btn")
    const orb = document.getElementById("orb")
    const result = document.getElementById("result")
    const status = document.getElementById("status")

   window.speechSynthesis.getVoices(); // loads the voice list early

    function speak(text){
    const speech = new SpeechSynthesisUtterance(text);
    const voices = window.speechSynthesis.getVoices();
    const girl = voices.find(v => v.name.includes("Google UK English Female"))
             || voices.find(v => v.name.includes("Zira"));

    if (girl) {
        speech.voice = girl;
    } else {
        speech.lang = "en-US";
    }

    speech.pitch = 1.3; // higher = girlier
    speech.rate = 1;    // speaking speed
    result.innerText += "\nAnora: " + text;
    window.speechSynthesis.speak(speech);
}

    const SpeechRecognition = window.SpeechRecognition ||
     window.webkitSpeechRecognition;

     if(!SpeechRecognition){
        alert("Speech Recognition not Supported");
     }

     const recognition = new SpeechRecognition();

     recognition.lang = "en-US"
     recognition.onstart = ()=>{
        btn.style.display="none";
        orb.style.display="block"; 
        status.innerText="🔊Listening";
     }

     recognition.onend = ()=>{
        btn.style.display="inline-block";
        orb.style.display="none"; 
        status.innerText="Idle";

     }
     
    recognition.onresult = (event) => {
    const command = event.results[0][0].transcript.toLowerCase();
    console.log(command);
    result.innerText = command;

    const has = (words) => command.includes(words);

if (has("who are you")) {
    speak("I am Anora, your personal AI virtual assistant, i can open your websites ,apps,and i can also tell you date and time as you say");
} else if (has("how are you")) {
    speak("I am doing great, thank you for asking");
} else if (has("what is the time now")) {
    speak("The time is " + new Date().toLocaleTimeString());
} else if (has("tell me today's date")) {
    speak("Today is " + new Date().toDateString());
} else if (has("thank you anora")) {
    speak("You are most welcome");
} else if (has("please open youtube")) {
    speak("Opening YouTube");
    window.open("https://www.youtube.com");
} else if (has("can you open google for me")) {
    speak("Opening Google");
    window.open("https://www.google.com");
    } else if (has(" open whatsapp") || has("what's app")) {
    speak("Opening WhatsApp");
    window.open("https://web.whatsapp.com");
} else if (has(" open linkedin") || has("linked in")) {
    speak("Opening LinkedIn");
    window.open("https://www.linkedin.com");
} else if (has("open file explorer")) {
    speak("Opening File Explorer");
    fetch("open.php", { method: "POST", headers: { "X-Anora": "1" } });
} else if (has("who made you") || has("who created you")) {
    speak("Anushka made me, and I am her first AI oriented project. She completed me on 24th December 2026");
} else if (has("good morning") || has("moarning")) {
    speak("good morning dear, tell me, how can i help you");
 } else if (has("good night") || has("nyte")) {
    speak("good night, sweet dreams , and sleep well");
} else if (has("i like your accent") || has("i really like your accent")) {
    speak("thank you, i speak somewhat british accent,by the way credit goes to my creator")
} else if (/\b(bye|goodbye|by|buy|see you)\b/.test(command)) {
    speak("Goodbye Anushkaa, have a lovely day");
} else if (has("nora") || has("hello")) {
    speak("Hello Anushkaa");
} else {
    speak("Sorry, I did not understand");
}

};

     btn.addEventListener("click",()=>{
        recognition.start();
     })

</script>



</body>
</html>