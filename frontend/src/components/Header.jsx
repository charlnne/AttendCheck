import { NavLink, useNavigate } from 'react-router-dom'
import { useAuth } from '../context/AuthContext'

const navItems = [
  { to: '/dashboard', icon: '📊', label: 'Dashboard' },
  { to: '/attendance', icon: '📅', label: 'Attendance' },
  { to: '/schedule', icon: '📑', label: 'Schedule' },
  { to: '/subject', icon: '📚', label: 'Subject List' },
  { to: '/studentlist', icon: '👥', label: 'Student List' },
]

const Header = () => {
  const { user, logout } = useAuth()
  const navigate = useNavigate()

  const handleLogout = () => {
    logout()
    navigate('/login')
  }

  return (
    <nav className="bg-white shadow-md p-4 fixed w-full top-0 z-50 transition-all duration-300">
      <div className="flex items-center justify-between flex-wrap">
        <div className="flex items-center flex-shrink-0 text-red-800 ml-3">
          <h1 className="text-4xl font-bold hover:text-red-900 transform transition-transform duration-300 hover:scale-110">
            AttendCheck
          </h1>
        </div>

        <div className="w-full flex justify-center lg:flex lg:items-center lg:w-auto text-center lg:text-left">
          <ul className="flex flex-col lg:flex-row lg:items-center lg:space-x-6 mt-4 mr-3 lg:mt-0">
            {navItems.map((item) => (
              <li key={item.to}>
                <NavLink
                  to={item.to}
                  className={({ isActive }) =>
                    `flex items-center justify-center space-x-2 text-base hover:text-red-800 hover:underline transition-all duration-300 hover:scale-105 ${
                      isActive ? 'text-red-800 font-bold' : 'text-gray-600'
                    }`
                  }
                >
                  <span>{item.icon}</span>
                  <span>{item.label}</span>
                </NavLink>
              </li>
            ))}
          </ul>
        </div>

        <div className="hidden lg:flex items-center space-x-4 mr-4">
          <span className="text-gray-700 text-base">
            Hello, <span className="text-red-800">{user?.username || 'Admin'}</span>
          </span>
          <button
            onClick={handleLogout}
            className="flex items-center justify-center space-x-2 text-red-700 hover:underline text-base transition-all duration-300 hover:scale-105"
          >
            <span>🚪</span>
            <span>Logout</span>
          </button>
        </div>
      </div>
    </nav>
  )
}

export default Header
