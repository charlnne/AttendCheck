import { Routes, Route, Navigate } from 'react-router-dom'
import Layout from './components/Layout'
import ProtectedRoute from './components/ProtectedRoute'
import Login from './pages/Login'
import Dashboard from './pages/Dashboard'
import Subjects from './pages/Subjects'
import SubjectDetail from './pages/SubjectDetail'
import Students from './pages/Students'
import StudentDetail from './pages/StudentDetail'
import StudentAssign from './pages/StudentAssign'
import Schedule from './pages/Schedule'
import Attendance from './pages/Attendance'
import MeetDetail from './pages/MeetDetail'

const App = () => (
  <Routes>
    <Route path="/login" element={<Login />} />
    <Route
      element={
        <ProtectedRoute>
          <Layout />
        </ProtectedRoute>
      }
    >
      <Route path="/dashboard" element={<Dashboard />} />
      <Route path="/subject" element={<Subjects />} />
      <Route path="/subject/:id" element={<SubjectDetail />} />
      <Route path="/studentlist" element={<Students />} />
      <Route path="/studentlist/:id" element={<StudentDetail />} />
      <Route path="/studentlist/:id/assign" element={<StudentAssign />} />
      <Route path="/schedule" element={<Schedule />} />
      <Route path="/attendance" element={<Attendance />} />
      <Route path="/meets/:id" element={<MeetDetail />} />
    </Route>
    <Route path="/" element={<Navigate to="/login" replace />} />
    <Route path="*" element={<Navigate to="/login" replace />} />
  </Routes>
)

export default App
