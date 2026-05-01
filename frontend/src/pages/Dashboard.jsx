import { useEffect, useState } from 'react'
import api from '../api/axios'

const formatPercent = (n) => `${Number(n).toFixed(0)}% increase`

const Dashboard = () => {
  const [data, setData] = useState(null)
  const [time, setTime] = useState('')
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState('')

  useEffect(() => {
    api.get('/dashboard')
      .then((res) => setData(res.data))
      .catch((err) => setError(err.response?.data?.message || 'Failed to load dashboard'))
      .finally(() => setLoading(false))
  }, [])

  useEffect(() => {
    const tick = () => {
      const now = new Date()
      const h = String(now.getHours()).padStart(2, '0')
      const m = String(now.getMinutes()).padStart(2, '0')
      const s = String(now.getSeconds()).padStart(2, '0')
      setTime(`${h}:${m}:${s}`)
    }
    tick()
    const id = setInterval(tick, 1000)
    return () => clearInterval(id)
  }, [])

  if (loading) return <div className="p-8">Loading...</div>
  if (error) return <div className="p-8 text-red-600">{error}</div>

  const today = data.attendanceToday

  return (
    <div className="bg-gradient-to-r from-red-50 via-white to-red-50 min-h-screen p-6">
      <div className="text-sm text-red-800 font-medium mb-6">
        / <span className="font-bold">Dashboard</span>
      </div>

      <div className="bg-gradient-to-b from-blue-200 via-blue-300 to-blue-400 p-4 rounded-lg shadow-xl text-center mb-8 transform hover:scale-105 transition-all max-w-xs mx-auto">
        <p className="text-gray-700 font-medium text-lg">Real-Time Clock</p>
        <p className="text-3xl font-bold text-white mt-2">{time}</p>
      </div>

      <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
        <StatCard label="Present | Today" value={today.present_count} pct={data.percentagePresentIncrease} />
        <StatCard label="Absent | Today" value={today.absent_count} pct={data.percentageAbsentIncrease} />
        <StatCard label="Permission | Today" value={today.permission_count} pct={data.percentagePermissionIncrease} />
        <StatCard label="Attendance | This Month" value={data.monthlyAttendance} pct={12} />
      </div>

      <div className="bg-white p-6 rounded-lg shadow-xl max-w-4xl mx-auto text-center transform hover:scale-105 transition-all">
        <p className="text-gray-500 font-medium mb-6">Report / Today</p>
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
          <ReportCard value={today.present_count} label="Attendance" color="green" />
          <ReportCard value={today.permission_count} label="Permission" color="yellow" />
          <ReportCard value={today.absent_count} label="Absent" color="red" />
        </div>
      </div>
    </div>
  )
}

const StatCard = ({ label, value, pct }) => (
  <div className="bg-white p-6 rounded-lg shadow-xl hover:shadow-2xl transition-shadow duration-300 text-center transform hover:scale-105">
    <p className="text-gray-500 font-medium">{label}</p>
    <p className="text-4xl font-bold text-red-800">{value ?? 0}</p>
    <p className="text-green-600 text-sm font-medium">{formatPercent(pct)}</p>
  </div>
)

const colorMap = {
  green: 'from-green-100 via-green-200 to-green-300 text-green-700',
  yellow: 'from-yellow-100 via-yellow-200 to-yellow-300 text-yellow-700',
  red: 'from-red-100 via-red-200 to-red-300 text-red-700',
}

const ReportCard = ({ value, label, color }) => (
  <div className={`flex flex-col items-center bg-gradient-to-b rounded-lg p-6 shadow-lg hover:shadow-xl transform hover:scale-105 transition-all ${colorMap[color]}`}>
    <p className="text-3xl font-bold mb-2">{value ?? 0}</p>
    <p className="text-sm font-medium text-gray-600">{label}</p>
  </div>
)

export default Dashboard
