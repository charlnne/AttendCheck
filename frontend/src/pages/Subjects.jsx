import { useEffect, useState } from 'react'
import { Link } from 'react-router-dom'
import api from '../api/axios'
import SubjectModal from '../components/SubjectModal'

const Subjects = () => {
  const [subjects, setSubjects] = useState([])
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState('')
  const [openMenuId, setOpenMenuId] = useState(null)
  const [modal, setModal] = useState(null)

  const load = () => {
    setLoading(true)
    api.get('/subjects')
      .then((res) => setSubjects(res.data))
      .catch((err) => setError(err.response?.data?.message || 'Failed to load'))
      .finally(() => setLoading(false))
  }

  useEffect(load, [])

  const handleDelete = async (id) => {
    if (!confirm('Are you sure you want to delete this subject?')) return
    try {
      await api.delete(`/subjects/${id}`)
      load()
    } catch (err) {
      alert(err.response?.data?.message || 'Delete failed')
    }
  }

  const openAdd = () => setModal({ mode: 'add' })

  const openEdit = (subject) => {
    const cls = subject.classes?.[0]
    const s = cls?.schedules || []
    setModal({
      mode: 'edit',
      id: subject.id,
      initial: {
        subjectName: subject.subjectName,
        semester: subject.semester,
        class: cls?.className || 'A',
        firstDay: s[0]?.day || 'Monday',
        firstStartTime: (s[0]?.startTime || '08:00').slice(0, 5),
        firstEndTime: (s[0]?.endTime || '10:00').slice(0, 5),
        secondDay: s[1]?.day || 'Wednesday',
        secondStartTime: (s[1]?.startTime || '08:00').slice(0, 5),
        secondEndTime: (s[1]?.endTime || '10:00').slice(0, 5),
      },
    })
  }

  if (loading) return <div className="p-8">Loading...</div>
  if (error) return <div className="p-8 text-red-600">{error}</div>

  return (
    <div className="bg-gradient-to-r from-red-50 via-white to-red-50 p-4 shadow-md rounded-lg space-y-4 pb-24">
      <div className="text-sm text-red-800 font-medium mb-6">
        <span className="font-bold">/ Subject List</span>
      </div>
      <label className="block text-red-800 text-3xl text-center font-bold mb-4">
        Subject Lists📚
      </label>

      <div className="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
        {subjects.map((subject) => (
          <div key={subject.id} className="bg-white rounded-xl shadow-lg p-6 text-center transform hover:scale-105 transition duration-300 relative">
            <h2 className="text-lg font-bold text-gray-800">{subject.subjectName}</h2>
            <p className="text-red-800 font-medium">
              {subject.classes?.map((c) => (
                <span key={c.id}>Class: {c.className}<br /></span>
              ))}
            </p>
            <button
              className="mt-4 px-6 py-2 bg-gradient-to-r from-red-700 via-red-800 to-red-900 text-white rounded-lg hover:scale-105 transition duration-300"
              onClick={() => setOpenMenuId(openMenuId === subject.id ? null : subject.id)}
            >
              More Actions
            </button>
            {openMenuId === subject.id && (
              <div className="absolute top-12 right-1 bg-white border border-red-800 rounded shadow-md z-10">
                <ul className="py-2 text-sm text-gray-700 text-left">
                  <li>
                    <Link to={`/subject/${subject.id}`} className="block px-4 py-2 hover:bg-gray-100 text-red-800">
                      Subject Detail
                    </Link>
                  </li>
                  <li>
                    <button onClick={() => { setOpenMenuId(null); openEdit(subject) }} className="block w-full text-left px-4 py-2 hover:bg-gray-100 text-red-800">
                      Update Subject
                    </button>
                  </li>
                  <li>
                    <button onClick={() => { setOpenMenuId(null); handleDelete(subject.id) }} className="block w-full text-left px-4 py-2 hover:bg-gray-100 text-red-800">
                      Delete Subject
                    </button>
                  </li>
                </ul>
              </div>
            )}
          </div>
        ))}
      </div>

      <div className="fixed bottom-0 left-0 w-full p-4 bg-white shadow-lg">
        <button onClick={openAdd} className="w-full px-6 py-3 text-xl font-bold rounded-lg bg-red-800 text-white hover:scale-95 transition-all duration-300">
          Add More Subject
        </button>
      </div>

      {modal && (
        <SubjectModal
          mode={modal.mode}
          id={modal.id}
          initial={modal.initial}
          onClose={() => setModal(null)}
          onSaved={() => { setModal(null); load() }}
        />
      )}
    </div>
  )
}

export default Subjects
