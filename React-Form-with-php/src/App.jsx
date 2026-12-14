
import { useState } from "react";
import "./App.css";

function App() {
  const [toast, setToast] = useState(null);
  const [loading, setLoading] = useState(false);

  async function handleSubmit(event) {
    event.preventDefault();

    const form = event.target;
    const formData = new FormData(form);

    setLoading(true);
    setToast(null);

    try {
      const response = await fetch(
        "http://localhost:8000/submit.php",
        {
          method: "POST",
          body: formData,
        }
      );

      const result = await response.json();

      if (!response.ok || !result.success) {
        throw new Error(result.message || "Registration failed.");
      }

      form.reset();

      setToast({
        type: "success",
        message: result.message,
      });

    } catch (error) {
      setToast({
        type: "error",
        message: error.message || "Something went wrong.",
      });

    } finally {
      setLoading(false);

      setTimeout(() => {
        setToast(null);
      }, 3500);
    }
  }

  return (
    <div className="page-container">

      {/* Toast Notification */}
      {toast && (
        <div
          className={`toast toast-${toast.type}`}
          role="status"
          aria-live="polite"
        >
          <span className="toast-indicator"></span>
          <span>{toast.message}</span>

          <button
            className="toast-close"
            onClick={() => setToast(null)}
            type="button"
            aria-label="Close notification"
          >
            ×
          </button>
        </div>
      )}

      <div className="form-card">

        <div className="form-header">
          <span className="form-label">
            STUDENT PORTAL
          </span>

          <h1>Registration</h1>

          <p>
            Enter your details to create a student account.
          </p>
        </div>

        <form onSubmit={handleSubmit}>

          <div className="form-group">
            <label htmlFor="name">Full Name</label>

            <input
              id="name"
              type="text"
              name="name"
              placeholder="Enter your full name"
              required
            />
          </div>

          <div className="form-group">
            <label htmlFor="email">Email Address</label>

            <input
              id="email"
              type="email"
              name="email"
              placeholder="name@example.com"
              required
            />
          </div>

          <div className="form-group">
            <label htmlFor="password">Password</label>

            <input
              id="password"
              type="password"
              name="password"
              placeholder="Create a password"
              required
              minLength={8}
            />
          </div>

          <button
            type="submit"
            className="submit-btn"
            disabled={loading}
          >
            {loading ? "Registering..." : "Create Account"}
            <span>{loading ? "" : "→"}</span>
          </button>

        </form>

        <div className="form-footer">
          <span>STUDENT REGISTRATION SYSTEM</span>
        </div>

      </div>
    </div>
  );
}

export default App;
