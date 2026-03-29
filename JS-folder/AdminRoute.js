import { Navigate } from "react-router-dom";

function AdminRoute({ children }) {
  const user = localStorage.getItem("employee");

  if (!user) {
    return <Navigate to="/login" />;
  }

  return children;
}

export default AdminRoute;