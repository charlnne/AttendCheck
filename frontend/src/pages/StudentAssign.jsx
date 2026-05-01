import { useEffect, useState } from 'react'
import { useParams, Link, useNavigate } from 'react-router-dom'
import api from '../api/axios'

const StudentAssign = () => {
  const { id } = useParams()
  const navigate = useNavigate()
  const [student, setStudent] = useState(null)
  const [allSubjects, setAllSubjects] = useState([])
  const [classes, setClasses] = useState([])
  const [subjectId, setSubjectId] = useState('')
  const [className, setClassName] = useState('')
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState('')
  const [success, setSuccess] = useState('')
  const [submitting, setSubmitting] = useState(false)

  useEffect(() => {
    api.get(`/students/${id}/assign-options`)
      .then((res) => {
        setStudent(res.data.student)
        setAllSubjects(res.data.allSubjects)
        setClasses(res.data.classes)
      })
      .catch((err) => setError(err.response?.data?.message || 'Failed to load'))
      .finally(() => setLoading(false))
  }, [id])

  const filteredClasses = subjectId
    ? classes.filter((c) => String(c.subject_id) === String(subjectId))
    : classes

  const handleSubmit = async (e) => {
    e.preventDefault()
    setSubmitting(true)
    setError('')
    setSuccess('')
    try {
      await api.post(`/students/${id}/assign`, { subject_id: subjectId, class: className })
      setSuccess('Student assigned successfully!')
      setTimeout(() => navigate(`/studentlist/${id}`), 800)
    } catch (err) {
      setError(err.response?.data?.message || 'Assign failed')
    } finally {
      setSubmitting(false)
    }
  }

  if (loading) return <div className="p-8">Loading...</div>
  if (!student) return <div className="p-8 text-red-600">{error}</div>

  return (
    <div className="bg-red-50 min-h-screen p-6 pb-24">
      <div className="text-sm text-red-800 font-medium mb-6">
        Student List / <span className="font-bold">{student.studentName}'s</span>{' '}
        <span className="font-bold">Assign</span>
      </div>
      <h1 className="text-3xl font-bold mb-8 text-center text-red-800">Assign Student</h1>

      {success && (
        <div className="bg-green-100 text-green-800 p-4 rounded-lg mb-4">{success}</div>
      )}
      {error && (
        <div className="bg-red-100 text-red-800 p-4 rounded-lg mb-4">{error}</div>
      )}

      <div className="bg-white p-6 rounded-lg shadow-lg">
        <form onSubmit={handleSubmit}>
          <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
              <label className="block text-gray-700 font-medium mb-2">Select Subject</label>
              <select value={subjectId} onChange={(e) => { setSubjectId(e.target.value); setClassName('') }}
                className="w-full p-3 border rounded-lg mb-4" required>
                <option value="">Select a subject</option>
                {allSubjects.map((s) => (
                  <option key={s.id} value={s.id}>{s.subjectName}</option>
                ))}
              </select>
            </div>
            <div>
              <label className="block text-gray-700 font-medium mb-2">Select Class</label>
              <select value={className} onChange={(e) => setClassName(e.target.value)}
                className="w-full p-3 border rounded-lg mb-4" required>
                <option value="">Select a class</option>
                {filteredClasses.map((c) => (
                  <option key={c.id} value={c.className}>Class {c.className}</option>
                ))}
              </select>
            </div>
          </div>
          <button type="submit" disabled={submitting}
            className="mt-4 bg-gradient-to-r from-red-700 via-red-800 to-red-900 text-white font-bold px-6 py-2 text-sm rounded-lg hover:shadow-xl hover:scale-105 duration-300 transition-all w-full disabled:opacity-50">
            {submitting ? 'Assigning...' : 'Assign Student'}
          </button>
        </form>
      </div>

      <div className="fixed bottom-10 left-10 p-2 bg-transparent">
        <Link to="/studentlist"
          className="inline-block bg-gradient-to-r from-red-700 via-red-800 to-red-900 text-white px-6 py-3 rounded-full hover:bg-red-200 hover:text-red-800 hover:border hover:border-red-800 hover:scale-105 transition-all duration-300">
          {'< Back'}
        </Link>
      </div>
    </div>
  )
}

export default StudentAssign
