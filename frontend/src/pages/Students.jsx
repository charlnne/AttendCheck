import { useEffect, useState } from 'react'
import { Link } from 'react-router-dom'
import api from '../api/axios'

const Students = () => {
  const [students, setStudents] = useState([])
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState('')
  const [openMenuId, setOpenMenuId] = useState(null)
  const [addOpen, setAddOpen] = useState(false)
  const [editTarget, setEditTarget] = useState(null)
  const [name, setName] = useState('')

  const load = () => {
    setLoading(true)
    api.get('/students')
      .then((res) => setStudents(res.data))
      .catch((err) => setError(err.response?.data?.message || 'Failed to load'))
      .finally(() => setLoading(false))
  }

  useEffect(load, [])

  const handleDelete = async (id) => {
    if (!confirm('Are you sure you want to remove this student?')) return
    try {
      await api.delete(`/students/${id}`)
      load()
    } catch (err) {
      alert(err.response?.data?.message || 'Delete failed')
    }
  }

  const handleAdd = async (e) => {
    e.preventDefault()
    try {
      await api.post('/students', { studentName: name })
      setAddOpen(false)
      setName('')
      load()
    } catch (err) {
      alert(err.response?.data?.message || 'Add failed')
    }
  }

  const openEdit = (student) => {
    setEditTarget(student)
    setName(student.studentName)
  }

  const handleEdit = async (e) => {
    e.preventDefault()
    try {
      await api.put(`/students/${editTarget.id}`, { studentName: name })
      setEditTarget(null)
      setName('')
      load()
    } catch (err) {
      alert(err.response?.data?.message || 'Update failed')
    }
  }

  if (loading) return <div className="p-8">Loading...</div>
  if (error) return <div className="p-8 text-red-600">{error}</div>

  return (
    <div className="bg-gradient-to-r from-red-50 via-white to-red-50 p-4 shadow-md rounded-lg space-y-6 pb-24">
      <div className="text-sm text-red-800 font-medium mb-6">
        <span className="font-bold">/ Student List</span>
      </div>
      <label className="block text-red-800 text-3xl text-center font-bold mb-4">
        Student Lists 👥
      </label>

      <div className="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
        {students.map((student) => (
          <div key={student.id} className="bg-white rounded-xl shadow-lg p-6 text-center transform hover:scale-105 transition duration-300 relative">
            <div className="w-24 h-24 mx-auto rounded-full overflow-hidden border-2 border-red-800 bg-gray-100 flex items-center justify-center">
              <span className="text-3xl font-bold text-red-800">
                {student.studentName?.[0]?.toUpperCase()}
              </span>
            </div>
            <h2 className="text-lg font-bold text-gray-800 mt-4">{student.studentName}</h2>
            <p className="text-red-800 font-medium">Student</p>
            <button
              className="mt-4 px-6 py-2 bg-gradient-to-r from-red-700 via-red-800 to-red-900 text-white rounded-lg hover:scale-105 transition duration-300"
              onClick={() => setOpenMenuId(openMenuId === student.id ? null : student.id)}
            >
              More Actions
            </button>
            {openMenuId === student.id && (
              <div className="absolute top-12 right-2 bg-white border border-red-800 rounded shadow-md z-10">
                <ul className="py-2 text-sm text-gray-700 text-left">
                  <li>
                    <Link to={`/studentlist/${student.id}`} className="block px-4 py-2 hover:bg-gray-100 text-red-800">
                      Student Detail
                    </Link>
                  </li>
                  <li>
                    <Link to={`/studentlist/${student.id}/assign`} className="block px-4 py-2 hover:bg-gray-100 text-red-800">
                      Assign Student
                    </Link>
                  </li>
                  <li>
                    <button onClick={() => { setOpenMenuId(null); handleDelete(student.id) }} className="block w-full text-left px-4 py-2 hover:bg-gray-100 text-red-800">
                      Remove Student
                    </button>
                  </li>
                  <li>
                    <button onClick={() => { setOpenMenuId(null); openEdit(student) }} className="block w-full text-left px-4 py-2 hover:bg-gray-100 text-red-800">
                      Edit Student Name
                    </button>
                  </li>
                </ul>
              </div>
            )}
          </div>
        ))}
      </div>

      <div className="fixed bottom-0 left-0 w-full p-4 bg-white shadow-lg">
        <button
          onClick={() => { setAddOpen(true); setName('') }}
          className="w-full px-6 py-3 text-xl font-bold rounded-lg bg-gradient-to-r from-red-700 via-red-800 to-red-900 text-white hover:scale-95 transition-all duration-300"
        >
          Add More Student
        </button>
      </div>

      {addOpen && (
        <Modal title="Add New Student" onClose={() => setAddOpen(false)}>
          <form onSubmit={handleAdd}>
            <div className="mb-4">
              <label className="block text-gray-700 font-medium mb-2">Student Name</label>
              <input type="text" value={name} onChange={(e) => setName(e.target.value)}
                className="w-full p-3 border-2 border-red-600 rounded-lg" required />
            </div>
            <div className="flex justify-end space-x-4">
              <button type="button" onClick={() => setAddOpen(false)}
                className="px-4 py-2 bg-gradient-to-r from-gray-500 via-gray-600 to-gray-700 text-white rounded-lg">
                Cancel
              </button>
              <button type="submit"
                className="px-4 py-2 bg-gradient-to-r from-red-700 via-red-800 to-red-900 text-white rounded-lg">
                Submit
              </button>
            </div>
          </form>
        </Modal>
      )}

      {editTarget && (
        <Modal title="Edit Student Name" onClose={() => setEditTarget(null)}>
          <form onSubmit={handleEdit}>
            <div className="mb-4">
              <label className="block text-gray-700 font-medium mb-2">Student Name</label>
              <input type="text" value={name} onChange={(e) => setName(e.target.value)}
                className="w-full p-3 border-2 border-red-600 rounded-lg" required />
            </div>
            <div className="flex justify-end space-x-4">
              <button type="button" onClick={() => setEditTarget(null)}
                className="px-4 py-2 bg-gradient-to-r from-gray-500 via-gray-600 to-gray-700 text-white rounded-lg">
                Cancel
              </button>
              <button type="submit"
                className="px-4 py-2 bg-gradient-to-r from-red-600 via-red-700 to-red-800 text-white rounded-lg">
                Save Changes
              </button>
            </div>
          </form>
        </Modal>
      )}
    </div>
  )
}

const Modal = ({ title, children, onClose }) => (
  <div className="fixed inset-0 bg-gray-800 bg-opacity-50 flex justify-center items-center z-50" onClick={onClose}>
    <div className="bg-white p-6 rounded-lg border-2 border-red-700 shadow-lg w-96" onClick={(e) => e.stopPropagation()}>
      <h2 className="text-xl font-bold text-red-800 mb-4">{title}</h2>
      {children}
    </div>
  </div>
)

export default Students
