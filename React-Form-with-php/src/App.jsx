
import { useState } from "react";
import "./App.css";

function App() {
  const [message, setMessage] = useState("");

  async function handleSubmit(event) {
    event.preventDefault();

    const formData = new FormData(event.target);

    try {
      const response = await fetch(
        "http://localhost:8000/submit.php",
        {
          method: "POST",
          body: formData,
        }
      );

      const result = await response.json();

      setMessage(result.message);

      if (result.success) {
        event.target.reset();
      }

    } catch (error) {
      setMessage("Something went wrong!");
    }
  }

  return (
    <div className="page-container">
      <div className="form-card">

        <div className="form-header">
          <div className="form-icon">🎓</div>
          <h1>Student Registration</h1>
          <p>Create your student account</p>
        </div>

        <form onSubmit={handleSubmit}>

          <div className="form-group">
            <label>Full Name</label>
            <input
              type="text"
              name="name"
              placeholder="Enter your full name"
              required
            />
          </div>

          <div className="form-group">
            <label>Email Address</label>
            <input
              type="email"
              name="email"
              placeholder="Enter your email"
              required
            />
          </div>

          <div className="form-group">
            <label>Password</label>
            <input
              type="password"
              name="password"
              placeholder="Create a password"
              required
            />
          </div>

          <button type="submit" className="submit-btn">
            Register Student →
          </button>

        </form>

        {message && (
          <div className="response-message">
            {message}
          </div>
        )}

        <p className="form-footer">
          Student Registration Portal
        </p>

      </div>
    </div>
  );
}

export default App;
