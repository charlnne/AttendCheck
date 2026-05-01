import { Outlet } from 'react-router-dom'
import Header from './Header'
import Footer from './Footer'

const Layout = () => (
  <div className="min-h-screen flex flex-col bg-white font-mono">
    <Header />
    <main className="flex-1 p-2 bg-white rounded-lg shadow-sm mx-4 my-4 mt-24">
      <Outlet />
    </main>
    <Footer />
  </div>
)

export default Layout
