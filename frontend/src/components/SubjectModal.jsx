import { useState } from 'react'
import api from '../api/axios'

const days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday']
const classLetters = Array.from({ length: 26 }, (_, i) => String.fromCharCode(65 + i))

const defaultForm = {
  subjectName: '',
  semester: 1,
  class: 'A',
  firstDay: 'Monday',
  firstStartTime: '08:00',
  firstEndTime: '10:00',
  secondDay: 'Wednesday',
  secondStartTime: '08:00',
  secondEndTime: '10:00',
}

const SubjectModal = ({ mode, id, initial, onClose, onSaved }) => {
  const [form, setForm] = useState(initial || defaultForm)
  const [submitting, setSubmitting] = useState(false)
  const [error, setError] = useState('')

  const handleChange = (e) => {
    setForm({ ...form, [e.target.name]: e.target.value })
  }

  const handleSubmit = async (e) => {
    e.preventDefault()
    setError('')
    setSubmitting(true)
    try {
      if (mode === 'add') {
        await api.post('/subjects', form)
      } else {
        await api.put(`/subjects/${id}`, form)
      }
      onSaved()
    } catch (err) {
      const errors = err.response?.data?.errors
      if (errors) {
        setError(Object.values(errors).flat().join(', '))
      } else {
        setError(err.response?.data?.message || 'Save failed')
      }
    } finally {
      setSubmitting(false)
    }
  }

  return (
    <div className="fixed inset-0 bg-gray-800 bg-opacity-50 flex justify-center items-center z-50">
      <div className="bg-white p-6 rounded-lg border-2 border-red-700 shadow-lg w-96 max-h-[80vh] overflow-y-auto">
        <h2 className="text-xl font-bold text-red-800 mb-4">
          {mode === 'add' ? 'Add New Subject' : 'Update Subject'}
        </h2>
        {error && (
          <div className="mb-4 p-3 text-sm text-red-800 bg-red-100 border border-red-300 rounded">
            {error}
          </div>
        )}
        <form onSubmit={handleSubmit}>
          <Field label="Subject Name">
            <input type="text" name="subjectName" value={form.subjectName} onChange={handleChange}
              className="w-full p-3 border-2 border-red-600 rounded-lg" required />
          </Field>
          <Field label="Semester">
            <input type="number" name="semester" value={form.semester} onChange={handleChange}
              className="w-full p-3 border-2 border-red-600 rounded-lg" required />
          </Field>
          <Field label="Class">
            <select name="class" value={form.class} onChange={handleChange}
              className="w-full p-3 border-2 border-red-600 rounded-lg">
              {classLetters.map((c) => <option key={c} value={c}>Class {c}</option>)}
            </select>
          </Field>
          <ScheduleFields prefix="first" form={form} onChange={handleChange} label="First Schedule" />
          <ScheduleFields prefix="second" form={form} onChange={handleChange} label="Second Schedule" />
          <button type="submit" disabled={submitting}
            className="mt-4 bg-red-800 text-white px-6 py-2 text-sm rounded-lg hover:shadow-xl hover:scale-105 duration-300 transition-all w-full disabled:opacity-50">
            {submitting ? 'Saving...' : mode === 'add' ? 'Add Subject' : 'Update Subject'}
          </button>
        </form>
        <button onClick={onClose}
          className="mt-4 bg-gray-500 text-white px-6 py-2 text-sm rounded-lg hover:shadow-xl hover:scale-105 duration-300 transition-all w-full">
          Cancel
        </button>
      </div>
    </div>
  )
}

const Field = ({ label, children }) => (
  <div className="mb-4">
    <label className="block text-gray-700 font-medium mb-2">{label}</label>
    {children}
  </div>
)

const ScheduleFields = ({ prefix, form, onChange, label }) => (
  <>
    <Field label={`${label} - Day`}>
      <select name={`${prefix}Day`} value={form[`${prefix}Day`]} onChange={onChange}
        className="w-full p-3 border-2 border-red-600 rounded-lg">
        {days.map((d) => <option key={d} value={d}>{d}</option>)}
      </select>
    </Field>
    <Field label={`${label} - Start Time`}>
      <input type="time" name={`${prefix}StartTime`} value={form[`${prefix}StartTime`]} onChange={onChange}
        className="w-full p-3 border-2 border-red-600 rounded-lg" required />
    </Field>
    <Field label={`${label} - End Time`}>
      <input type="time" name={`${prefix}EndTime`} value={form[`${prefix}EndTime`]} onChange={onChange}
        className="w-full p-3 border-2 border-red-600 rounded-lg" required />
    </Field>
  </>
)

export default SubjectModal
