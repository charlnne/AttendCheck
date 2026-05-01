import { useState } from 'react'
import { useNavigate, Navigate } from 'react-router-dom'
import api from '../api/axios'
import { useAuth } from '../context/AuthContext'

const Login = () => {
  const { login, isAuthenticated } = useAuth()
  const navigate = useNavigate()
  const [username, setUsername] = useState('')
  const [password, setPassword] = useState('')
  const [error, setError] = useState('')
  const [loading, setLoading] = useState(false)

  if (isAuthenticated) return <Navigate to="/dashboard" replace />

  const handleSubmit = async (e) => {
    e.preventDefault()
    setError('')
    setLoading(true)
    try {
      const res = await api.post('/login', { username, password })
      if (res.data.success) {
        login(res.data.user)
        navigate('/dashboard')
      } else {
        setError(res.data.message || 'Invalid credentials')
      }
    } catch (err) {
      setError(err.response?.data?.message || 'Failed to connect to server')
    } finally {
      setLoading(false)
    }
  }

  return (
    <div className="flex flex-col md:flex-row justify-between items-center h-screen px-6 md:px-20">
      <div className="max-w-lg mb-8 md:mb-0 md:ml-20 text-center md:text-left">
        <h1 className="text-5xl font-bold">
          Attendance <span className="text-red-500">for your student</span>
        </h1>
        <p className="mt-6 text-gray-600 text-lg leading-relaxed">
          "Track and manage student attendance effortlessly with our reliable solutions. Stay organized and ensure accurate records while fostering accountability and engagement among your students. Simplify your attendance process today!"
        </p>
      </div>

      <div className="bg-white p-8 rounded-lg shadow-lg w-full max-w-sm mx-auto md:mr-24">
        <h2 className="text-2xl font-semibold mb-6">Login</h2>

        {error && (
          <div className="mb-4 p-4 text-red-800 bg-red-100 border border-red-300 rounded-lg">
            {error}
          </div>
        )}

        <form onSubmit={handleSubmit}>
          <input
            type="text"
            className="block w-full px-4 py-2 border rounded-lg mb-4 focus:outline-none focus:ring-2 focus:ring-red-500"
            placeholder="Username"
            value={username}
            onChange={(e) => setUsername(e.target.value)}
            required
          />
          <input
            type="password"
            className="block w-full px-4 py-2 border rounded-lg mb-4 focus:outline-none focus:ring-2 focus:ring-red-500"
            placeholder="Password"
            value={password}
            onChange={(e) => setPassword(e.target.value)}
            required
          />
          <button
            type="submit"
            disabled={loading}
            className="w-full bg-red-500 text-white py-2 rounded-lg hover:bg-red-600 disabled:opacity-50"
          >
            {loading ? 'Logging in...' : 'Login'}
          </button>
        </form>

        <div className="mt-6 text-center text-sm text-gray-500">
          Use <span className="font-mono">admin</span> / <span className="font-mono">123</span>
        </div>
      </div>
    </div>
  )
}

export default Login
