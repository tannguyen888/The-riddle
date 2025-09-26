<?php
$quizArray = [
    'Programming Languages' => [
        [
            'question' => 'Which languages are commonly used for web development?',
            'answers' => ['Python', 'JavaScript', 'C++', 'PHP'],
            'correct' => ['JavaScript', 'PHP']
        ],
        [
            'question' => 'Which programming languages support object-oriented programming?',
            'answers' => ['C', 'Java', 'Python', 'Assembly'],
            'correct' => ['Java', 'Python']
        ]
    ],
    'Web Development' => [
        [
            'question' => 'What technologies are part of the web development stack?',
            'answers' => ['HTML', 'CSS', 'SQL', 'JavaScript'],
            'correct' => ['HTML', 'CSS', 'JavaScript']
        ],
        [
            'question' => 'Which tools are used for version control in web development?',
            'answers' => ['Git', 'Docker', 'Subversion', 'Kubernetes'],
            'correct' => ['Git', 'Subversion']
        ]
    ],
    'Computer Hardware' => [
        [
            'question' => 'Which components are essential for a computer to function?',
            'answers' => ['CPU', 'Monitor', 'RAM', 'Keyboard'],
            'correct' => ['CPU', 'RAM']
        ],
        [
            'question' => 'Which devices are considered storage devices?',
            'answers' => ['SSD', 'Mouse', 'HDD', 'Printer'],
            'correct' => ['SSD', 'HDD']
        ]
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
  <style>
        body { font-family: Arial; max-width: 600px; margin: 20px auto; }
        .error { color: red; display: none; }
        .result { margin-top: 20px; padding: 10px; border: 1px solid #ccc; }
        .correct { color: green; font-weight: bold; }
        .incorrect { color: red; font-weight: bold; }
        .feedback { font-weight: bold; }
    </style>
<body>
    <h1>COMP1230 Quiz Application</h1>
    <form method="GET" id="categoryForm" action="">
        <label>Choose a category</label>
         <select name="category" id="category">
            <option value="">-- Select --</option>
     <?php
foreach ($quizArray as $category => $items) {
  
    echo "<option value=\"$category\">$category</option>";
}
?>
         </select>
        <button type="button" onclick=getTopics()>get Topics</button>


    </form>
    <div id="quizContainer"></div>

    
 <script>
function getTopics() {
    const quizArray = <?php echo json_encode($quizArray); ?>;
    const category = document.getElementById('category').value;
    const container = document.getElementById('quizContainer');

    container.innerHTML = '';

    if (!category) {
        alert("Please select a category!");
        return;
    }

    const questions = quizArray[category];
    let html = '';

   
    for (let i = 0; i < questions.length; i++) {
        html += `<div class="question-block">
                    <h2>Q${i+1}: ${questions[i].question}</h2>
                    <ul>`;
        for (let j = 0; j < questions[i].answers.length; j++) {
            html += `<li style="list-style:none;">
                        <button type="button" class="answer-btn" 
                                data-question="${i}" 
                                data-answer="${questions[i].answers[j]}">
                            ${questions[i].answers[j]}
                        </button>
                     </li>`;
        }
        html += `</ul>
                 <button class="submit-btn" data-question="${i}">Submit</button>
                 </div>`;
    }

    container.innerHTML = html;

    const answerButtons = container.querySelectorAll('.answer-btn');
    answerButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            const questionIndex = btn.dataset.question;

           
          

            btn.style.backgroundColor = 'lightblue';
        });
    });


    const submitButtons = container.querySelectorAll('.submit-btn');
    submitButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            const questionIndex = parseInt(btn.dataset.question);
            const answerBtns = container.querySelectorAll(`.answer-btn[data-question='${questionIndex}']`);

            answerBtns.forEach(abtn => {
                const userAnswer = abtn.dataset.answer;
                  let userSelected = false;
            answerBtns.forEach(abtn => {
                if (abtn.style.backgroundColor === 'lightblue') {
                    userSelected = true;
                }
            });

            if (!userSelected) {
                alert("Please select an answer!");
                return;
            }
                if (questions[questionIndex].correct.includes(userAnswer)) {
                    abtn.style.backgroundColor = 'lightgreen'; 
                } else if (abtn.style.backgroundColor === 'lightblue') {
                    abtn.style.backgroundColor = 'lightcoral'; 
                }
            });
        });
    });
}
</script>


  
</body>
</html>