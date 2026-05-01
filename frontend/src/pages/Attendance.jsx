import { useEffect, useState } from 'react'
import api from '../api/axios'

const statusColors = {
  Masuk: 'bg-green-100 text-green-800',
  Izin: 'bg-yellow-100 text-yellow-800',
  Absen: 'bg-red-100 text-red-800',
}

const Attendance = () => {
  const [allSubjects, setAllSubjects] = useState([])
  const [classes, setClasses] = useState([])
  const [subjectId, setSubjectId] = useState('')
  const [className, setClassName] = useState('')
  const [date, setDate] = useState('')
  const [topic, setTopic] = useState('')
  const [students, setStudents] = useState([])
  const [subjectName, setSubjectName] = useState('')
  const [statuses, setStatuses] = useState({})
  const [loadingStudents, setLoadingStudents] = useState(false)
  const [submitting, setSubmitting] = useState(false)
  const [message, setMessage] = useState('')
  const [error, setError] = useState('')

  useEffect(() => {
    api.get('/attendance/options')
      .then((res) => {
        setAllSubjects(res.data.allSubjects)
        setClasses(res.data.classes)
      })
  }, [])

  const filteredClasses = subjectId
    ? classes.filter((c) => String(c.subject_id) === String(subjectId))
    : []

  const handleGenerate = async (e) => {
    e.preventDefault()
    setError('')
    setMessage('')
    setStudents([])
    setLoadingStudents(true)
    try {
      const res = await api.get('/attendance/students', {
        params: { subject_id: subjectId, class: className },
      })
      setStudents(res.data.students || [])
      setSubjectName(res.data.subjectName || '')
      const initial = {}
      ;(res.data.students || []).forEach((s) => { initial[s.id] = 'Masuk' })
      setStatuses(initial)
    } catch (err) {
      setError(err.response?.data?.message || 'Failed to load students')
    } finally {
      setLoadingStudents(false)
    }
  }

  const handleSubmit = async (e) => {
    e.preventDefault()
    setSubmitting(true)
    setError('')
    setMessage('')
    try {
      await api.post('/attendance', {
        subject_id: subjectId,
        class: className,
        date,
        topic,
        status: statuses,
      })
      setMessage('Attendance recorded successfully!')
      setStudents([])
      setStatuses({})
    } catch (err) {
      setError(err.response?.data?.message || 'Submit failed')
    } finally {
      setSubmitting(false)
    }
  }

  return (
    <div className="bg-gradient-to-r from-red-50 via-white to-red-50 min-h-screen p-6 pb-24">
      <div className="text-sm text-red-800 font-medium mb-6">
        Attendance / <span className="font-bold">Attendance Sheet</span>
      </div>

      {message && <div className="bg-green-100 text-green-800 p-4 rounded-lg mb-4">{message}</div>}
      {error && <div className="bg-red-100 text-red-800 p-4 rounded-lg mb-4">{error}</div>}

      <div className="bg-white p-6 rounded-lg shadow-xl mb-6">
        <form onSubmit={handleGenerate}>
          <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
              <label className="block text-gray-700 font-medium mb-2">Select Subject</label>
              <select value={subjectId} onChange={(e) => { setSubjectId(e.target.value); setClassName('') }}
                className="w-full p-3 border rounded-lg focus:ring focus:ring-red-300" required>
                <option value="">Select a subject</option>
                {allSubjects.map((s) => <option key={s.id} value={s.id}>{s.subjectName}</option>)}
              </select>
            </div>
            <div>
              <label className="block text-gray-700 font-medium mb-2">Select Class</label>
              <select value={className} onChange={(e) => setClassName(e.target.value)}
                className="w-full p-3 border rounded-lg focus:ring focus:ring-red-300" required>
                <option value="">Select a class</option>
                {filteredClasses.map((c) => (
                  <option key={c.id} value={c.className}>Class {c.className}</option>
                ))}
              </select>
            </div>
            <div>
              <label className="block text-gray-700 font-medium mb-2">Date</label>
              <input type="date" value={date} onChange={(e) => setDate(e.target.value)}
                className="w-full p-3 border rounded-lg focus:ring focus:ring-red-300" required />
            </div>
            <div>
              <label className="block text-gray-700 font-medium mb-2">Topic</label>
              <input type="text" value={topic} onChange={(e) => setTopic(e.target.value)}
                className="w-full p-3 border rounded-lg focus:ring focus:ring-red-300" required />
            </div>
          </div>
          <button type="submit" disabled={loadingStudents}
            className="mt-4 bg-gradient-to-r from-red-700 via-red-800 to-red-900 text-white px-4 py-2 rounded-lg hover:scale-105 duration-300 disabled:opacity-50">
            {loadingStudents ? 'Loading...' : 'Generate Sheet'}
          </button>
          <p className="mt-2 text-sm text-red-600 font-medium">
            ⬆️ Click this first before submitting attendance
          </p>
        </form>
      </div>

      {students.length > 0 && (
        <div className="bg-white p-6 rounded-lg shadow-xl">
          <h3 className="text-lg font-bold text-gray-700 mb-4">
            Subject: <span className="text-red-800">{subjectName}</span>'s Attendance Sheet
          </h3>
          <form onSubmit={handleSubmit}>
            <table className="w-full border-collapse border border-gray-200">
              <thead>
                <tr className="bg-red-100 text-left">
                  <th className="border p-3">#</th>
                  <th className="border p-3">Student Name</th>
                  <th className="border p-3">Status</th>
                </tr>
              </thead>
              <tbody>
                {students.map((s, idx) => (
                  <tr key={s.id} className="border-t hover:bg-gray-50 transition">
                    <td className="p-3 border">{idx + 1}</td>
                    <td className="p-3 border">{s.studentName}</td>
                    <td className="p-3 border">
                      <select
                        value={statuses[s.id] || 'Masuk'}
                        onChange={(e) => setStatuses({ ...statuses, [s.id]: e.target.value })}
                        className={`p-2 border rounded focus:ring focus:ring-red-300 ${statusColors[statuses[s.id] || 'Masuk']}`}
                      >
                        <option value="Masuk">Masuk</option>
                        <option value="Izin">Izin</option>
                        <option value="Absen">Absen</option>
                      </select>
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
            <div className="fixed bottom-0 left-0 w-full p-4 bg-white shadow-lg">
              <button type="submit" disabled={submitting}
                className="w-full px-6 py-3 text-xl font-bold rounded-lg bg-gradient-to-r from-red-700 via-red-800 to-red-900 text-white hover:scale-95 transition-all duration-300 disabled:opacity-50">
                {submitting ? 'Submitting...' : 'Submit Attendance'}
              </button>
            </div>
          </form>
        </div>
      )}
    </div>
  )
}

export default Attendance
