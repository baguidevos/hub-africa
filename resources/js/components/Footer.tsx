export default function Footer() {
    return (
        <footer className="bg-cal-poly-red py-16 px-6 lg:px-16">
            <div className="max-w-7xl mx-auto">
                <div className="flex flex-col lg:flex-row items-start justify-between">
                    {/* Logo Section */}
                    <div className="mb-8 lg:mb-0">
                        {/* Stylized Logo */}
                       <img src="/images/logo.png" alt="Logo" height={100} width={100}/>
                    </div>

                    {/* Links Columns */}
                    <div className="grid grid-cols-1 md:grid-cols-3 gap-8 lg:gap-16">
                        {/* Column 1: A propos */}
                        <div>
                            <h3 className="text-white font-semibold text-lg mb-4">A propos</h3>
                            <ul className="space-y-2">
                                <li>
                                    <a href="#" className="text-white hover:text-office-red-2 transition-colors">
                                        Notre mission
                                    </a>
                                </li>
                                <li>
                                    <a href="#" className="text-white hover:text-office-red-2 transition-colors">
                                        Articles
                                    </a>
                                </li>
                            </ul>
                        </div>

                        {/* Column 2: Support */}
                        <div>
                            <h3 className="text-white font-semibold text-lg mb-4">Support</h3>
                            <ul className="space-y-2">
                                <li>
                                    <a href="#" className="text-white hover:text-office-red-2 transition-colors">
                                        FAQ
                                    </a>
                                </li>
                                <li>
                                    <a href="#" className="text-white hover:text-office-red-2 transition-colors">
                                        Nous contacter
                                    </a>
                                </li>
                                <li>
                                    <a href="#" className="text-white hover:text-office-red-2 transition-colors">
                                        Politique de confidentialité
                                    </a>
                                </li>
                            </ul>
                        </div>

                        {/* Column 3: Réseaux */}
                        <div>
                            <h3 className="text-white font-semibold text-lg mb-4">Réseaux</h3>
                            <ul className="space-y-2">
                                <li>
                                    <a href="#" className="text-white hover:text-office-red-2 transition-colors">
                                        Facebook
                                    </a>
                                </li>
                                <li>
                                    <a href="#" className="text-white hover:text-office-red-2 transition-colors">
                                        Youtube
                                    </a>
                                </li>
                                <li>
                                    <a href="#" className="text-white hover:text-office-red-2 transition-colors">
                                        LinkedIn
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    );
}
