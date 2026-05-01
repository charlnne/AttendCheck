import { useEffect, useState } from 'react'
import { useParams, Link } from 'react-router-dom'
import api from '../api/axios'

const statusGradient = {
  masuk: 'bg-gradient-to-r from-green-400 via-green-500 to-green-600 text-white',
  absen: 'bg-gradient-to-r from-red-400 via-red-500 to-red-600 text-white',
  izin: 'bg-gradient-to-r from-yellow-400 via-yellow-500 to-yellow-600 text-white',
}

const cap = (s) => s ? s[0].toUpperCase() + s.slice(1).toLowerCase() : ''

const MeetDetail = () => {
  const { id } = useParams()
  const [data, setData] = useState(null)
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState('')

  useEffect(() => {
    api.get(`/meets/${id}`)
      .then((res) => setData(res.data))
      .catch((err) => setError(err.response?.data?.message || 'Failed to load'))
      .finally(() => setLoading(false))
  }, [id])

  if (loading) return <div className="p-8">Loading...</div>
  if (error) return <div className="p-8 text-red-600">{error}</div>
  if (!data) return null

  const { meet } = data
  const subject = meet.classes?.subject
  const students = meet.classes?.students || []

  const getAttendance = (student) => {
    const join = student.joins?.find((j) => j.classes_id === meet.classes_id)
    return join?.attendances?.find((a) => a.meet_id === meet.id)
  }

  return (
    <div className="bg-gradient-to-r from-red-50 via-white to-red-50 p-4 shadow-md rounded-lg space-y-4 pb-24">
      <div className="text-sm text-red-800 font-medium mb-6">
        Subject List / <span>{subject?.subjectName} / <span className="font-bold">Meet Detail</span></span>
      </div>

      <label className="block text-gray-800 text-2xl font-bold">Meet Description</label>
      <p className="text-lg text-gray-800">{meet.topic}</p>

      <label className="block text-gray-800 text-2xl font-bold mb-4">Semester</label>
      <p className="text-lg text-gray-800">Semester: {subject?.semester}</p>

      <label className="block text-gray-800 text-2xl font-bold mb-4">Student List</label>

      <div className="bg-gray-50 p-6 rounded-lg shadow-lg">
        <table className="min-w-full table-auto">
          <thead>
            <tr className="bg-red-800">
              <th className="border p-2 text-white">Student Name</th>
              <th className="border p-2 text-white">Attendance</th>
            </tr>
          </thead>
          <tbody>
            {students.map((student, idx) => {
              const attendance = getAttendance(student)
              const status = attendance?.statusAbsen?.toLowerCase()
              const colorCls = statusGradient[status] || 'bg-gradient-to-r from-gray-400 via-gray-500 to-gray-600 text-gray-800'
              return (
                <tr key={student.id} className={idx % 2 === 0 ? 'bg-red-100' : 'bg-white'}>
                  <td className="border p-2 text-center text-gray-800">{student.studentName}</td>
                  <td className={`border p-2 text-center ${colorCls}`}>
                    {attendance ? cap(attendance.statusAbsen) : 'N/A'}
                  </td>
                </tr>
              )
            })}
          </tbody>
        </table>
      </div>

      <div className="fixed bottom-10 left-10 p-2 bg-transparent">
        <Link to={`/subject/${subject?.id}`}
          className="inline-block bg-gradient-to-r from-red-700 via-red-800 to-red-900 text-white px-6 py-3 rounded-full hover:bg-red-200 hover:text-red-800 hover:border hover:border-red-800 hover:scale-105 transition-all duration-300">
          {'< Back'}
        </Link>
      </div>
    </div>
  )
}

export default MeetDetail
