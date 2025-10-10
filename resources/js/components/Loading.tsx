import React from 'react';

interface LoadingProps {
    message?: string;
}

const Loading: React.FC<LoadingProps> = ({ message = "Chargement..." }) => {
    return (
        <div className="fixed inset-0 bg-gradient-to-b from-gray-50 to-white z-50 flex items-center justify-center">
            <style dangerouslySetInnerHTML={{
                __html: `
                    .loader {
                        width: 64px;
                        height: 64px;
                        position: relative;
                        background-image:
                          linear-gradient(#000 16px, transparent 0) ,
                          linear-gradient(#84cc16 16px, transparent 0) ,
                          linear-gradient(#84cc16 16px, transparent 0) ,
                          linear-gradient(#000 16px, transparent 0);
                        background-repeat: no-repeat;
                        background-size: 16px 16px;
                        background-position: left top , left bottom , right top , right bottom;
                        animation: rotate 1s linear infinite;
                    }
                    @keyframes rotate {
                        0% {
                            width: 64px;
                            height: 64px;
                            transform: rotate(0deg)
                        }
                        50% {
                            width: 30px;
                            height: 30px;
                            transform: rotate(180deg)
                        }
                        100% {
                            width: 64px;
                            height: 64px;
                            transform: rotate(360deg)
                        }
                    }
                `
            }} />
            <span className="loader"></span>
        </div>
    );
};

export default Loading;
