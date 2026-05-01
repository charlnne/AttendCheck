import { useEffect, useState } from 'react'
import { useParams, Link } from 'react-router-dom'
import api from '../api/axios'

const SubjectDetail = () => {
  const { id } = useParams()
  const [subject, setSubject] = useState(null)
  const [meets, setMeets] = useState([])
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState('')

  useEffect(() => {
    Promise.all([api.get(`/subjects/${id}`), api.get(`/subjects/${id}/meets`)])
      .then(([s, m]) => {
        setSubject(s.data)
        setMeets(m.data)
      })
      .catch((err) => setError(err.response?.data?.message || 'Failed to load'))
      .finally(() => setLoading(false))
  }, [id])

  if (loading) return <div className="p-8">Loading...</div>
  if (error) return <div className="p-8 text-red-600">{error}</div>
  if (!subject) return null

  const cls = subject.classes?.[0]

  return (
    <div className="bg-gradient-to-r from-red-50 via-white to-red-50 container mx-auto p-8 pb-24">
      <div className="text-sm text-red-700 font-medium mb-6">
        Subject List / <span className="font-bold">{subject.subjectName}</span>
      </div>
      <h1 className="text-4xl font-bold mb-8 text-center text-gray-800">
        Subject: <span className="text-red-800">{subject.subjectName}</span>
      </h1>
      <p className="text-xl text-gray-800 font-bold">
        Semester: <span className="font-normal">{subject.semester}</span>
      </p>
      <p className="text-xl text-gray-800 font-bold">
        Class: <span className="font-normal">{cls?.className}</span>
      </p>

      <h2 className="text-2xl text-gray-800 font-bold mt-8 mb-4">Meets</h2>
      <div className="bg-gray-100 p-6 rounded-lg shadow-lg">
        {meets.length === 0 ? (
          <p className="text-gray-500 text-center">No meets yet</p>
        ) : (
          <div className="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
            {meets.map((meet) => (
              <Link
                key={meet.id}
                to={`/meets/${meet.id}`}
                className="border-2 shadow-xl bg-white border-gray-200 w-full flex flex-col p-4 rounded-lg hover:bg-red-100 cursor-pointer h-48 items-center justify-center hover:border-red-800 transition-all duration-300 hover:shadow-xl hover:scale-105"
              >
                <p className="text-xl font-semibold text-center text-red-800">
                  Meet on <span className="font-bold text-red-800">{meet.date}</span>
                </p>
                <p className="text-gray-700 text-center">{meet.topic}</p>
              </Link>
            ))}
          </div>
        )}
      </div>

      <div className="fixed bottom-10 left-10 p-2 bg-transparent">
        <Link
          to="/subject"
          className="inline-block bg-gradient-to-r from-red-700 via-red-800 to-red-900 text-white px-6 py-3 rounded-full hover:bg-red-200 hover:text-red-800 hover:border hover:border-red-800 hover:scale-105 transition-all duration-300"
        >
          {'< Back'}
        </Link>
      </div>
    </div>
  )
}

export default SubjectDetail
