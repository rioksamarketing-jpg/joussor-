export function AuthLayout({ children }: { children: React.ReactNode }) {
  return (
    <main className="grid min-h-screen bg-background lg:grid-cols-[1fr_0.85fr]">
      <section className="hidden bg-primary px-12 py-14 text-white lg:block">
        <div className="flex h-full flex-col justify-between">
          <div>
            <p className="text-lg text-[#DCE1FF]">جسور للتدريب التعاوني</p>
            <h1 className="mt-8 max-w-xl text-5xl font-bold leading-tight">إدارة كاملة لرحلة التدريب من التسجيل حتى شهادة الإنجاز</h1>
          </div>
          <div className="grid grid-cols-3 gap-4 text-center">
            <div className="rounded-card bg-white/10 p-5">
              <p className="text-3xl font-bold">8</p>
              <p className="text-sm text-[#DCE1FF]">فرص تجريبية</p>
            </div>
            <div className="rounded-card bg-white/10 p-5">
              <p className="text-3xl font-bold">7</p>
              <p className="text-sm text-[#DCE1FF]">أدوار</p>
            </div>
            <div className="rounded-card bg-white/10 p-5">
              <p className="text-3xl font-bold">100%</p>
              <p className="text-sm text-[#DCE1FF]">واجهة عربية</p>
            </div>
          </div>
        </div>
      </section>
      <section className="flex items-center justify-center p-4">{children}</section>
    </main>
  );
}
