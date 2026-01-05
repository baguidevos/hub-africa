import { ArrowRight } from 'lucide-react';
import { Link } from '@inertiajs/react';

export default function CTA() {
    return (
        <section className="py-24 px-6 lg:px-16 bg-[#2F3284]">
            <div className="max-w-4xl mx-auto text-center">
                {/* Title */}
                <h2 className="text-4xl lg:text-5xl font-bold text-white leading-tight mb-6">
                    Prêt à transformer <span className="text-[#F8B81D]">votre idée</span> ?
                </h2>

                {/* Description */}
                <p className="text-xl text-blue-100/80 leading-relaxed mb-10 max-w-2xl mx-auto">
                    Rejoignez l'écosystème Hub-Africa et bénéficiez de l'accompagnement nécessaire pour faire décoller votre startup.
                </p>

                {/* CTA Button */}
                <Link
                    href="/account-type-selection"
                    className="inline-flex items-center justify-center px-8 py-4 bg-[#F8B81D] text-[#2F3284] font-bold rounded-xl hover:bg-yellow-400 transition-all shadow-lg hover:shadow-xl group"
                >
                    Rejoindre la communauté
                    <ArrowRight className="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform" />
                </Link>
            </div>
        </section>
    );
}
