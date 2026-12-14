
import "./App.css";

function App() {

  function handleSubmit(event) {
    event.preventDefault();
    console.log("Form submitted!");
  }

  return (
    <div className="page-container">

      <div className="form-card">

        <div className="form-header">
          <div className="form-icon">🎓</div>
          <h1>Student Registration</h1>
          <p>Create your student account</p>
        </div>

        
        <form
          action="http://localhost:8000/submit.php"
          method="POST"
        >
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
            Register Student
          </button>
        </form>


        <p className="form-footer">
          Student Registration Portal
        </p>

      </div>

    </div>
  );
}

export default App;
