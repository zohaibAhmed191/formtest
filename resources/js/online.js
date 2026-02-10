function waitForEcho() {
    if (!window.Echo) {
        return setTimeout(waitForEcho, 50);
    }

    window.Echo.join('online')
        .here((users) => {
            updateCount(users.length);
        })
        .joining(() => {
            increment();
        })
        .leaving(() => {
            decrement();
        });
}

let count = 0;

function updateCount(val) {
    count = val;
    render();
}

function increment() {
    count++;
    render();
}

function decrement() {
    count = Math.max(0, count - 1);
    render();
}

function render() {
    const el = document.getElementById('online-count');
    if (el) el.innerText = count;
}

waitForEcho();
