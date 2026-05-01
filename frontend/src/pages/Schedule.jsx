import { useEffect, useState } from 'react'
import api from '../api/axios'

const Schedule = () => {
  const [subjects, setSubjects] = useState([])
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState('')

  useEffect(() => {
    api.get('/schedule')
      .then((res) => setSubjects(res.data))
      .catch((err) => setError(err.response?.data?.message || 'Failed to load'))
      .finally(() => setLoading(false))
  }, [])

  if (loading) return <div className="p-8">Loading...</div>
  if (error) return <div className="p-8 text-red-600">{error}</div>

  const rows = []
  subjects.forEach((subject, sIdx) => {
    subject.classes?.forEach((cls, cIdx) => {
      const evenSubject = sIdx % 2 === 0
      const evenClass = cIdx % 2 === 0
      const bg = evenSubject
        ? (evenClass ? 'bg-white' : 'bg-red-100')
        : (evenClass ? 'bg-red-100' : 'bg-white')
      rows.push({ subject, cls, bg, key: `${subject.id}-${cls.id}` })
    })
  })

  return (
    <div className="container bg-gradient-to-r from-red-50 via-white to-red-50 p-6 shadow-lg rounded-xl space-y-6">
      <div className="text-sm text-red-800 font-medium mb-6">
        Schedule / <span className="font-bold">Classes Schedule</span>
      </div>
      <h1 className="text-4xl font-bold mb-8 text-center text-red-800 tracking-wide">
        Classes Schedule 📑
      </h1>

      <table className="min-w-full table-auto rounded-lg overflow-hidden shadow-md bg-white">
        <thead>
          <tr className="bg-red-800 hover:bg-red-700 transition duration-300">
            <th className="border border-red-50 p-3 text-white">Subject</th>
            <th className="border border-red-50 p-3 text-white">Class</th>
            <th className="border border-red-50 p-3 text-white">Year</th>
            <th className="border border-red-50 p-3 text-white">Schedule</th>
          </tr>
        </thead>
        <tbody>
          {rows.length === 0 ? (
            <tr><td colSpan={4} className="text-center p-4 text-gray-500">No schedules</td></tr>
          ) : (
            rows.map(({ subject, cls, bg, key }) => (
              <tr key={key} className={`${bg} hover:bg-red-50 transition duration-300`}>
                <td className="border border-red-50 p-3 text-center text-gray-800">{subject.subjectName}</td>
                <td className="border border-red-50 p-3 text-center text-gray-800">{cls.className}</td>
                <td className="border border-red-50 p-3 text-center text-gray-800">{cls.year}</td>
                <td className="border border-red-50 p-3 text-center text-gray-800">
                  {cls.schedules?.map((s) => (
                    <p key={s.id} className="text-sm text-gray-700">
                      {s.day} - {s.startTime} to {s.endTime}
                    </p>
                  ))}
                </td>
              </tr>
            ))
          )}
        </tbody>
      </table>
    </div>
  )
}

export default Schedule
