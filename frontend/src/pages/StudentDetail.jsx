import { useEffect, useState } from 'react'
import { useParams, Link } from 'react-router-dom'
import api from '../api/axios'

const StudentDetail = () => {
  const { id } = useParams()
  const [student, setStudent] = useState(null)
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState('')

  useEffect(() => {
    api.get(`/students/${id}`)
      .then((res) => setStudent(res.data))
      .catch((err) => setError(err.response?.data?.message || 'Failed to load'))
      .finally(() => setLoading(false))
  }, [id])

  if (loading) return <div className="p-8">Loading...</div>
  if (error) return <div className="p-8 text-red-600">{error}</div>
  if (!student) return null

  return (
    <div className="container mx-auto p-8 bg-red-50 min-h-screen pb-24">
      <div className="text-sm text-red-800 font-medium mb-6">
        Student List / <span className="font-bold">{student.studentName}'s</span>{' '}
        <span className="font-bold">Details & Subjects</span>
      </div>
      <h1 className="text-3xl font-bold mb-8 text-center text-red-800">Student Details</h1>

      <div className="bg-white p-6 rounded-lg shadow-md mb-4">
        <p className="text-2xl font-semibold text-red-800 mb-2">
          <span className="text-gray-800">Student Name:</span> {student.studentName}
        </p>
      </div>

      <div className="bg-white p-6 rounded-lg shadow-lg">
        <h2 className="text-xl font-semibold text-red-800 mb-4">
          {student.studentName}<span className="text-gray-800">'s Subjects detail</span>
        </h2>
        <table className="table-auto w-full border-collapse border border-red-50">
          <thead>
            <tr className="bg-red-800 text-white">
              <th className="px-4 py-2 border border-red-50">Subject Name</th>
              <th className="px-4 py-2 border border-red-50">Class</th>
              <th className="px-4 py-2 border border-red-50">Year</th>
            </tr>
          </thead>
          <tbody>
            {student.subjects?.length === 0 ? (
              <tr><td colSpan={3} className="text-center px-4 py-4 text-gray-500">No subjects assigned</td></tr>
            ) : (
              student.subjects?.map((subject, idx) => {
                const cls = student.classes?.find((c) => c.subject_id === subject.id)
                return (
                  <tr key={subject.id} className={idx % 2 === 0 ? 'bg-red-100' : 'bg-white'}>
                    <td className="px-4 py-2 border border-red-50">{subject.subjectName}</td>
                    <td className="px-4 py-2 border border-red-50">{cls?.className || 'N/A'}</td>
                    <td className="px-4 py-2 border border-red-50">{cls?.year || 'N/A'}</td>
                  </tr>
                )
              })
            )}
          </tbody>
        </table>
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

export default StudentDetail
