import { Link } from '@inertiajs/react';
import { MapPin, Mail, Phone, Facebook, Twitter, Linkedin, Instagram } from 'lucide-react';

export default function Footer({ mail }: { mail: string }) {
    const currentYear = new Date().getFullYear();

    const quickLinks = [
        { name: 'Événements', href: '/#events' },
        { name: 'Outils', href: '/#tools' },
        { name: 'Projets', href: '/#projects' },
        { name: 'SAEs', href: '/#structures' },
        { name: 'Contact', href: '/#contact' },
    ];

    const resources = [
        { name: 'Articles', href: '/articles' },
        { name: 'Tous les projets', href: '/projets' },
        { name: 'Toutes les SAEs', href: '/structures' },
        { name: 'Performances', href: '/performances' },
        { name: 'FAQ', href: '#' },
    ];

    const legal = [
        { name: 'Politique de confidentialité', href: '#' },
        { name: "Conditions d'utilisation", href: '#' },
        { name: 'Mentions légales', href: '#' },
    ];

    const socialLinks = [
        { name: 'Facebook', icon: Facebook, href: '#' },
        { name: 'Twitter', icon: Twitter, href: '#' },
        { name: 'LinkedIn', icon: Linkedin, href: '#' },
        { name: 'Instagram', icon: Instagram, href: '#' },
    ];

    return (
        <footer className="bg-white text-gray-600 font-sans border-t border-gray-200">
            {/* Main Footer Content */}
            <div className="max-w-7xl mx-auto px-6 lg:px-8 py-16">
                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12 ">
                    {/* Brand Section */}
                    <div className="lg:col-span-1 align-center">
                        <div className="mb-6">
                            <Link href="/" className="inline-block">
                                <img
                                    src="/images/koworkers.png"
                                    alt="Hub-Africa Logo"
                                    className="h-20 w-auto"
                                />
                            </Link>
                        </div>
                        <p className="text-gray-600 text-sm leading-relaxed mb-6">
                            <span className="text-brand-primary font-semibold">Hub-Africa</span> unifie l'écosystème entrepreneurial du Togo et crée des opportunités pour les entrepreneurs, les structures d'accompagnement et les partenaires.
                        </p>
                        <div className="flex space-x-3">
                            {socialLinks.map((social) => {
                                const Icon = social.icon;
                                return (
                                    <a
                                        key={social.name}
                                        href={social.href}
                                        className="w-10 h-10 bg-gray-100 hover:bg-brand-primary rounded-xl flex items-center justify-center transition-all duration-300 hover:scale-110 group"
                                        aria-label={social.name}
                                    >
                                        <Icon className="w-5 h-5 text-gray-500 group-hover:text-brand-secondary transition-colors" />
                                    </a>
                                );
                            })}
                        </div>
                    </div>

                    {/* Quick Links */}
                    <div>
                        <h3 className="text-gray-900 font-bold text-lg mb-6 relative inline-block">
                            Liens rapides
                            <span className="absolute bottom-0 left-0 w-12 h-0.5 bg-brand-primary"></span>
                        </h3>
                        <ul className="space-y-3">
                            {quickLinks.map((link) => (
                                <li key={link.name}>
                                    <Link
                                        href={link.href}
                                        className="text-gray-600 hover:text-brand-primary transition-colors duration-200 text-sm flex items-center group"
                                    >
                                        <span className="w-0 group-hover:w-2 h-0.5 bg-brand-primary mr-0 group-hover:mr-2 transition-all duration-200"></span>
                                        {link.name}
                                    </Link>
                                </li>
                            ))}
                        </ul>
                    </div>

                    {/* Resources */}
                    <div>
                        <h3 className="text-gray-900 font-bold text-lg mb-6 relative inline-block">
                            Ressources
                            <span className="absolute bottom-0 left-0 w-12 h-0.5 bg-brand-primary"></span>
                        </h3>
                        <ul className="space-y-3">
                            {resources.map((link) => (
                                <li key={link.name}>
                                    <Link
                                        href={link.href}
                                        className="text-gray-600 hover:text-brand-primary transition-colors duration-200 text-sm flex items-center group"
                                    >
                                        <span className="w-0 group-hover:w-2 h-0.5 bg-brand-primary mr-0 group-hover:mr-2 transition-all duration-200"></span>
                                        {link.name}
                                    </Link>
                                </li>
                            ))}
                        </ul>
                    </div>

                    {/* Contact Info */}
                    <div>
                        <h3 className="text-gray-900 font-bold text-lg mb-6 relative inline-block">
                            Contact
                            <span className="absolute bottom-0 left-0 w-12 h-0.5 bg-brand-primary"></span>
                        </h3>
                        <div className="space-y-4">
                            <div className="flex items-start space-x-3 group">
                                <div className="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:bg-brand-primary/10 transition-colors">
                                    <MapPin className="w-5 h-5 text-brand-primary" />
                                </div>
                                <div>
                                    <p className="text-gray-600 text-sm leading-relaxed">
                                        Lomé, Togo<br />
                                        {/* Université de Lomé */}
                                    </p>
                                </div>
                            </div>
                            <div className="flex items-start space-x-3 group">
                                <div className="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:bg-brand-primary/10 transition-colors">
                                    <Mail className="w-5 h-5 text-brand-primary" />
                                </div>
                                <div>
                                    <a href={`mailto:${mail}`} className="text-gray-600 hover:text-brand-primary text-sm transition-colors">
                                        {mail}
                                    </a>
                                </div>
                            </div>
                            <div className="flex items-start space-x-3 group">
                                <div className="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:bg-brand-primary/10 transition-colors">
                                    <Phone className="w-5 h-5 text-brand-primary" />
                                </div>
                                <div>
                                    <a href="tel:+22890000000" className="text-gray-600 hover:text-brand-primary text-sm transition-colors">
                                        +228 92 40 70 89
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {/* CTA Section */}
                <div className="bg-gradient-to-r from-brand-secondary to-brand-secondary/90 rounded-2xl p-8 mb-12 relative overflow-hidden">
                    <div className="absolute top-0 right-0 w-64 h-64 bg-brand-primary/10 rounded-full -translate-y-1/2 translate-x-1/3 blur-3xl"></div>
                    <div className="relative z-10 text-center">
                        <h3 className="text-2xl font-bold text-white mb-3">Rejoignez notre écosystème</h3>
                        <p className="text-gray-200 mb-6 max-w-2xl mx-auto">
                            Faites partie d'une communauté dynamique d'entrepreneurs, de coachs et de structures d'accompagnement.
                        </p>
                        <Link
                            href="/account-type-selection"
                            className="inline-flex items-center px-8 py-3 bg-brand-primary text-brand-secondary font-bold rounded-xl hover:bg-brand-primary/90 transition-all duration-300 shadow-lg hover:shadow-xl hover:scale-105"
                        >
                            Commencer maintenant
                            <svg className="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </Link>
                    </div>
                </div>
            </div>

            {/* Bottom Bar */}
            <div className="border-t border-gray-200">
                <div className="max-w-7xl mx-auto px-6 lg:px-8 py-6">
                    <div className="flex flex-col md:flex-row items-center justify-between gap-4">
                        <div className="text-gray-600 text-sm text-center md:text-left">
                            © {currentYear} <span className="text-brand-primary font-semibold">Hub-Africa</span>. Tous droits réservés.
                        </div>
                        <div className="flex flex-wrap justify-center gap-6">
                            {legal.map((link) => (
                                <a
                                    key={link.name}
                                    href={link.href}
                                    className="text-gray-600 hover:text-brand-primary transition-colors duration-200 text-sm"
                                >
                                    {link.name}
                                </a>
                            ))}
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    );
}
