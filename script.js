// =====================================================
// Lesson 1: JavaScript basics
// =====================================================

// 1. Variables
let age = 20;                 // let: value badal sakti hai
const myName = "Qaswa";       // const: value nahi badalti
console.log(myName, age);

// Types: string, number, boolean, array, object
const city = "Lahore";                        // string
const marks = 85;                             // number
const isStudent = true;                       // boolean
const skills = ["HTML", "CSS", "JavaScript"]; // array
const person = { name: "Qaswa", age: 20 };    // object

// 2. Function
function greet(name) {
    return "Hello " + name;
}
console.log(greet("Qaswa"));

// 3. If / else
if (age >= 18) {
    console.log("Adult");
} else {
    console.log("Minor");
}

// 4. Loop
for (const skill of skills) {
    console.log("I know " + skill);
}

// 5. Puzzle: 1 se 10 tak numbers ka total
let total = 0;
for (let i = 1; i <= 10; i++) {
    total = total + i;
}
console.log("Total:", total);   // 55

// 6. Puzzle: sirf even numbers print karein
for (let i = 1; i <= 10; i++) {
    if (i % 2 === 0) {
        console.log(i);
    }
}

// 7. Lesson ka sawal: even ya odd
function evenOrOdd(number) {
    if (number % 2 === 0) {
        return "even";
    } else {
        return "odd";
    }
}
console.log(evenOrOdd(4));  // even
console.log(evenOrOdd(7));  // odd


// =====================================================
// Lesson 2: DOM - button se page badlein
// (dark mode ab refresh ke baad bhi yaad rehta hai)
// =====================================================

const title = document.querySelector("#title");
const themeBtn = document.querySelector("#theme-btn");

// Dark ya light mode ke mutabiq page aur text set karta hai
function applyTheme(isDark) {
    document.body.classList.toggle("dark", isDark);

    if (isDark) {
        title.textContent = "Welcome to My Dark Mode!";
        themeBtn.textContent = "Switch to Light Mode";
    } else {
        title.textContent = "My Personal Profile";
        themeBtn.textContent = "Switch to Dark Mode";
    }
}

// Page khulte hi purani choice wapas lagayen
let savedTheme = null;
try {
    savedTheme = localStorage.getItem("theme");
} catch (error) {
    savedTheme = null;
}
applyTheme(savedTheme === "dark");

// Button dabane par badlein aur choice save karein
themeBtn.addEventListener("click", () => {
    const isDark = !document.body.classList.contains("dark");
    applyTheme(isDark);

    try {
        localStorage.setItem("theme", isDark ? "dark" : "light");
    } catch (error) {
        // save na ho to koi masla nahi
    }
});


// =====================================================
// Lesson 3: To-do list
// =====================================================

const todoForm = document.querySelector("#todo-form");
const todoInput = document.querySelector("#todo-input");
const todoList = document.querySelector("#todo-list");
const todoCount = document.querySelector("#todo-count");

// 1. Data: tasks ka array. Har task ek object hai.
let tasks = [];

// 2. localStorage se purane tasks wapas lana (bonus)
try {
    const saved = localStorage.getItem("tasks");
    if (saved) {
        tasks = JSON.parse(saved);
    }
} catch (error) {
    tasks = [];
}

// 3. Tasks ko save karna
function saveTasks() {
    try {
        localStorage.setItem("tasks", JSON.stringify(tasks));
    } catch (error) {
        // agar save na ho sake to koi masla nahi
    }
}

// 4. render(): list saaf karke har task dobara banata hai
function render() {
    todoList.innerHTML = "";

    tasks.forEach((task, index) => {
        const li = document.createElement("li");
        if (task.done) {
            li.classList.add("done");
        }

        const span = document.createElement("span");
        span.textContent = task.text;

        const doneBtn = document.createElement("button");
        doneBtn.type = "button";
        doneBtn.textContent = task.done ? "Undo" : "Done";
        doneBtn.addEventListener("click", () => {
            tasks[index].done = !tasks[index].done;
            saveTasks();
            render();
        });

        const removeBtn = document.createElement("button");
        removeBtn.type = "button";
        removeBtn.className = "remove-btn";
        removeBtn.textContent = "Remove";
        removeBtn.addEventListener("click", () => {
            tasks.splice(index, 1);
            saveTasks();
            render();
        });

        const actions = document.createElement("div");
        actions.className = "todo-actions";
        actions.append(doneBtn, removeBtn);

        li.append(span, actions);
        todoList.appendChild(li);
    });

    const remaining = tasks.filter((task) => !task.done).length;
    todoCount.textContent = tasks.length === 0
        ? "No tasks yet. Add your first one!"
        : remaining + " of " + tasks.length + " tasks left";
}

// 5. Naya task add karna
todoForm.addEventListener("submit", (event) => {
    event.preventDefault();               // page reload nahi hoga

    const text = todoInput.value.trim();
    if (text === "") {
        return;
    }

    tasks.push({ text: text, done: false });
    todoInput.value = "";
    saveTasks();
    render();
});

// 6. Page khulte hi list dikhayen
render();