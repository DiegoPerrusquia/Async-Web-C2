# Async-Web-C2

**Stateless HTTP Command & Control Implementation.**
Proof of Concept targeting Linux environments via Named Pipes (FIFOs) and Asynchronous I/O polling.

### [ ARCHITECTURE ]

**Client-Side (Implant Logic)**
* **Language:** Python 3 (Standard Library + Requests).
* **Communication:** Asynchronous Threading for non-blocking I/O.
* **Transport:** HTTP POST (Body-only payloads) to evade web server access logs.

**Server-Side (Beacon)**
* **Language:** PHP (Minimalist execution stub).
* **Logic:** Blind command execution via `system()`.

---

### [ OPERATIONAL MECHANICS ]

**1. Session Persistence in Stateless Protocol**
Leverages **Linux Named Pipes** (`mkfifo`) to maintain a pseudo-interactive shell session over stateless HTTP requests.
```bash
mkfifo input.pipe; tail -f input.pipe | /bin/sh 2>&1 > output.pipe
